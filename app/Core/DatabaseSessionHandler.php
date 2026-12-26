<?php

declare(strict_types=1);

namespace App\Core;

use SessionHandlerInterface;
use SessionUpdateTimestampHandlerInterface;

/**
 * Stores sessions in the `sessions` table so that a user can
 * revoke all their active sessions ("déconnexion de toutes les sessions").
 */
final class DatabaseSessionHandler implements SessionHandlerInterface, SessionUpdateTimestampHandlerInterface
{
    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $row = Database::fetch(
            'SELECT payload FROM sessions WHERE id = :id AND last_activity > :min',
            ['id' => $id, 'min' => time() - $this->lifetime()]
        );
        return $row ? (string) base64_decode($row['payload']) : '';
    }

    public function write(string $id, string $data): bool
    {
        $userId = $_SESSION['user_id'] ?? null;
        $adminId = $_SESSION['admin_id'] ?? null;
        Database::query(
            'INSERT INTO sessions (id, user_id, admin_id, ip_address, user_agent, payload, last_activity)
             VALUES (:id, :uid, :aid, :ip, :ua, :payload, :ts)
             ON DUPLICATE KEY UPDATE user_id = VALUES(user_id), admin_id = VALUES(admin_id), ip_address = VALUES(ip_address),
               user_agent = VALUES(user_agent), payload = VALUES(payload), last_activity = VALUES(last_activity)',
            [
                'id' => $id,
                'uid' => $userId ? (int) $userId : null,
                'aid' => $adminId ? (int) $adminId : null,
                'ip' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
                'ua' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
                'payload' => base64_encode($data),
                'ts' => time(),
            ]
        );
        return true;
    }

    public function destroy(string $id): bool
    {
        Database::delete('sessions', 'id = :id', ['id' => $id]);
        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        return Database::delete('sessions', 'last_activity < :t', ['t' => time() - $max_lifetime]);
    }

    public function validateId(string $id): bool
    {
        return (bool) Database::value('SELECT 1 FROM sessions WHERE id = :id', ['id' => $id]);
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        return $this->write($id, $data);
    }

    private function lifetime(): int
    {
        return (int) config('session.lifetime', 120) * 60;
    }
}
