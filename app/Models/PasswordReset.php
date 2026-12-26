<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class PasswordReset
{
    public const TOKEN_TTL_SECONDS = 1800; // 30 minutes
    public const MAX_REQUESTS_PER_WINDOW = 3;
    public const RATE_WINDOW_SECONDS = 900; // 15 minutes

    /**
     * Recherche un compte actif (client ou administrateur) par email.
     *
     * @return array{type: string, id: int, email: string, name: string}|null
     */
    public static function findAccountByEmail(string $email): ?array
    {
        $normalized = mb_strtolower(trim($email));

        $admin = Database::fetch(
            'SELECT id, firstname, lastname, email FROM admins WHERE LOWER(email) = :em AND is_active = 1 LIMIT 1',
            ['em' => $normalized]
        );
        if ($admin) {
            return [
                'type' => 'admin',
                'id' => (int) $admin['id'],
                'email' => (string) $admin['email'],
                'name' => trim(($admin['firstname'] ?? '') . ' ' . ($admin['lastname'] ?? '')) ?: 'Administrateur',
            ];
        }

        $user = Database::fetch(
            "SELECT id, firstname, lastname, email FROM users WHERE LOWER(email) = :em AND status = 'active' LIMIT 1",
            ['em' => $normalized]
        );
        if ($user) {
            return [
                'type' => 'user',
                'id' => (int) $user['id'],
                'email' => (string) $user['email'],
                'name' => trim(($user['firstname'] ?? '') . ' ' . ($user['lastname'] ?? '')) ?: 'Client',
            ];
        }

        return null;
    }

    /**
     * Génère un jeton cryptographique unique (256 bits) stocké haché en SHA-256.
     */
    public static function createToken(string $email): string
    {
        $normalized = mb_strtolower(trim($email));
        self::purgeExpired();

        Database::delete('password_resets', 'LOWER(email) = :em', ['em' => $normalized]);

        $plainToken = bin2hex(random_bytes(32));
        $hashedToken = hash('sha256', $plainToken);

        Database::insert('password_resets', [
            'email' => $normalized,
            'token' => $hashedToken,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $plainToken;
    }

    /**
     * Vérifie qu'un jeton existe, correspond en temps constant et n'a pas expiré.
     */
    public static function verifyToken(string $email, string $plainToken): bool
    {
        $normalized = mb_strtolower(trim($email));
        if ($normalized === '' || !preg_match('/^[a-f0-9]{64}$/', $plainToken)) {
            return false;
        }

        $row = Database::fetch(
            'SELECT email, token, created_at FROM password_resets WHERE LOWER(email) = :em ORDER BY created_at DESC LIMIT 1',
            ['em' => $normalized]
        );
        if (!$row) {
            return false;
        }

        $createdAt = strtotime((string) $row['created_at']);
        if ($createdAt === false || (time() - $createdAt) > self::TOKEN_TTL_SECONDS) {
            Database::delete('password_resets', 'LOWER(email) = :em', ['em' => $normalized]);
            return false;
        }

        return hash_equals((string) $row['token'], hash('sha256', $plainToken));
    }

    /**
     * Retourne l'email associé à un jeton valide (pour pré-remplir le formulaire de réinitialisation).
     */
    public static function findValidEmailByToken(string $plainToken): ?string
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $plainToken)) {
            return null;
        }

        self::purgeExpired();
        $hashed = hash('sha256', $plainToken);

        $row = Database::fetch(
            'SELECT email, token, created_at FROM password_resets WHERE token = :tok LIMIT 1',
            ['tok' => $hashed]
        );
        if (!$row) {
            return null;
        }

        $createdAt = strtotime((string) $row['created_at']);
        if ($createdAt === false || (time() - $createdAt) > self::TOKEN_TTL_SECONDS) {
            Database::delete('password_resets', 'token = :tok', ['tok' => $hashed]);
            return null;
        }

        return (string) $row['email'];
    }

    /**
     * Consomme le jeton à usage unique, met à jour le mot de passe et révoque les sessions actives.
     *
     * @return string|null 'admin', 'user', ou null si le jeton/compte est invalide.
     */
    public static function consumeAndUpdatePassword(string $email, string $plainToken, string $newPassword): ?string
    {
        $normalized = mb_strtolower(trim($email));
        if (!self::verifyToken($normalized, $plainToken)) {
            return null;
        }

        $account = self::findAccountByEmail($normalized);
        if (!$account) {
            Database::delete('password_resets', 'LOWER(email) = :em', ['em' => $normalized]);
            return null;
        }

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $updatedType = $account['type'];

        $adminRow = Database::fetch(
            'SELECT id FROM admins WHERE LOWER(email) = :em AND is_active = 1 LIMIT 1',
            ['em' => $normalized]
        );
        if ($adminRow) {
            Database::update('admins', ['password' => $passwordHash], 'id = :id', ['id' => (int) $adminRow['id']]);
            Database::delete('sessions', 'admin_id = :aid', ['aid' => (int) $adminRow['id']]);
            $updatedType = 'admin';
        }

        $userRow = Database::fetch(
            "SELECT id FROM users WHERE LOWER(email) = :em AND status = 'active' LIMIT 1",
            ['em' => $normalized]
        );
        if ($userRow) {
            Database::update('users', ['password' => $passwordHash], 'id = :id', ['id' => (int) $userRow['id']]);
            Database::delete('sessions', 'user_id = :uid', ['uid' => (int) $userRow['id']]);
        }

        // Consommation immédiate du jeton (usage unique)
        Database::delete('password_resets', 'LOWER(email) = :em', ['em' => $normalized]);

        return $updatedType;
    }

    /**
     * Supprime tous les jetons expirés (> 30 minutes).
     */
    public static function purgeExpired(): void
    {
        $cutoff = date('Y-m-d H:i:s', time() - self::TOKEN_TTL_SECONDS);
        Database::delete('password_resets', 'created_at < :cutoff', ['cutoff' => $cutoff]);
    }

    /**
     * Construit l'email HTML sécurisé de réinitialisation.
     */
    public static function buildEmailHtml(string $recipientName, string $resetUrl): string
    {
        $safeName = htmlspecialchars($recipientName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $safeUrl = htmlspecialchars($resetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

        return <<<HTML
<div style="font-family:Inter,Arial,sans-serif;background:#030926;color:#e2e8f0;padding:32px;border-radius:16px;max-width:560px;margin:0 auto;">
  <h2 style="color:#38a8ff;margin:0 0 12px;">Élite Business — Réinitialisation du mot de passe</h2>
  <p style="font-size:14px;line-height:1.6;">Bonjour <strong>{$safeName}</strong>,</p>
  <p style="font-size:14px;line-height:1.6;">
    Vous avez demandé la réinitialisation de votre mot de passe sur <strong>Élite Business</strong>.
    Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe sécurisé :
  </p>
  <p style="text-align:center;margin:28px 0;">
    <a href="{$safeUrl}" style="display:inline-block;padding:14px 28px;background:#1e82ff;color:#ffffff;text-decoration:none;font-weight:700;border-radius:999px;font-size:14px;">
      Réinitialiser mon mot de passe
    </a>
  </p>
  <p style="font-size:12px;color:#94a3b8;line-height:1.6;">
    Ce lien est strictement personnel, à usage unique et expire automatiquement dans <strong>30 minutes</strong>.<br>
    Si vous n'êtes pas à l'origine de cette demande, ignorez simplement cet email : votre mot de passe actuel reste inchangé.
  </p>
  <p style="font-size:11px;color:#64748b;word-break:break-all;margin-top:16px;">
    Lien direct : {$safeUrl}
  </p>
</div>
HTML;
    }
}
