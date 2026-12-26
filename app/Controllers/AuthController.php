<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Mailer;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Models\PasswordReset;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin(Request $request): Response
    {
        return $this->view('auth/login', [
            'metaTitle' => 'Connexion Client | Elite Business'
        ]);
    }

    public function login(Request $request): Response
    {
        $ip = $request->ip();
        $rateKey = "login:{$ip}";
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return $this->json([
                'success' => false,
                'message' => "Trop de tentatives de connexion. Réessayez dans {$seconds} secondes."
            ], 429);
        }

        $validated = $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        // 1. Vérifier si l'utilisateur est un Administrateur
        $admin = Database::fetch(
            "SELECT a.*, r.name as role_name, r.slug as role_slug
             FROM admins a
             JOIN roles r ON r.id = a.role_id
             WHERE a.email = :em AND a.is_active = 1 LIMIT 1",
            ['em' => $validated['email']]
        );

        if ($admin && password_verify($validated['password'], $admin['password'])) {
            RateLimiter::clear($rateKey);
            Auth::loginAdmin($admin);
            // S'il existe également dans la table users, synchroniser la session client
            $user = User::verifyCredentials($validated['email'], $validated['password']);
            if ($user) {
                Auth::login($user);
            }
            return $this->json([
                'success' => true,
                'message' => 'Connexion administrateur réussie !',
                'redirect' => route('admin.dashboard')
            ]);
        }

        // 2. Sinon, vérifier s'il s'agit d'un Client
        $user = User::verifyCredentials($validated['email'], $validated['password']);

        if (!$user) {
            RateLimiter::hit($rateKey, 300);
            return $this->json(['success' => false, 'message' => 'Identifiants incorrects ou compte inactif.'], 401);
        }

        RateLimiter::clear($rateKey);
        Auth::login($user);

        return $this->json([
            'success' => true,
            'message' => 'Ravi de vous revoir !',
            'redirect' => route('account')
        ]);
    }

    public function showRegister(Request $request): Response
    {
        return $this->view('auth/register', [
            'metaTitle' => 'Créer un Compte | Elite Business'
        ]);
    }

    public function register(Request $request): Response
    {
        $rateKey = 'register:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return $this->json([
                'success' => false,
                'message' => "Trop de créations de compte récentes. Réessayez dans {$seconds} secondes."
            ], 429);
        }
        RateLimiter::hit($rateKey, 900);

        $validated = $this->validate($request, [
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => 'required|email|max:190|unique:users,email',
            'phone' => 'nullable|phone',
            'password' => 'required|password|confirmed',
        ]);

        $userId = User::createWithPassword([
            'firstname' => $validated['firstname'],
            'lastname' => $validated['lastname'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'status' => 'active'
        ]);

        $user = User::find($userId);
        Auth::login($user);

        return $this->json([
            'success' => true,
            'message' => 'Votre compte a été créé avec succès.',
            'redirect' => route('account')
        ]);
    }

    public function showForgotPassword(Request $request): Response
    {
        return $this->view('auth/forgot_password', [
            'metaTitle' => 'Mot de passe oublié | Élite Business',
            'devResetUrl' => Session::getFlash('_dev_reset_url'),
        ], 'layouts/minimal');
    }

    public function sendResetLink(Request $request): Response
    {
        $ip = $request->ip();
        $ipKey = "pwd_reset_ip:{$ip}";
        if (RateLimiter::tooManyAttempts($ipKey, PasswordReset::MAX_REQUESTS_PER_WINDOW)) {
            $seconds = RateLimiter::availableIn($ipKey);
            $this->error("Trop de demandes de réinitialisation. Veuillez patienter {$seconds} secondes.");
            return $this->redirect(route('password.request'));
        }

        $email = mb_strtolower(trim((string) $request->input('email', '')));
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('Veuillez saisir une adresse email valide.');
            return $this->redirect(route('password.request'));
        }

        $emailKey = 'pwd_reset_email:' . hash('sha256', $email);
        if (RateLimiter::tooManyAttempts($emailKey, PasswordReset::MAX_REQUESTS_PER_WINDOW)) {
            $seconds = RateLimiter::availableIn($emailKey);
            $this->error("Une demande récente existe déjà pour cette adresse. Réessayez dans {$seconds} secondes.");
            return $this->redirect(route('password.request'));
        }

        RateLimiter::hit($ipKey, PasswordReset::RATE_WINDOW_SECONDS);
        RateLimiter::hit($emailKey, PasswordReset::RATE_WINDOW_SECONDS);

        $account = PasswordReset::findAccountByEmail($email);
        if ($account) {
            $token = PasswordReset::createToken($account['email']);
            $resetUrl = route('password.reset', ['token' => $token]);
            $html = PasswordReset::buildEmailHtml($account['name'], $resetUrl);

            $sent = (new Mailer())->send(
                $account['email'],
                'Réinitialisation de votre mot de passe — Élite Business',
                $html,
                $account['name']
            );

            // En environnement local uniquement (Laragon sans SMTP), exposer un lien temporaire de test
            if (!$sent && config('app.env') === 'local' && config('app.debug')) {
                Session::flash('_dev_reset_url', $resetUrl);
            }
        }

        // Message générique volontaire (protection anti-énumération de comptes)
        $this->success('Si un compte actif correspond à cette adresse email, un lien sécurisé valable 30 minutes vient de vous être envoyé.');
        return $this->redirect(route('password.request'));
    }

    public function showResetPassword(Request $request, string $token): Response
    {
        $email = PasswordReset::findValidEmailByToken($token);
        if ($email === null) {
            $this->error('Ce lien de réinitialisation est invalide ou a expiré (validité : 30 minutes). Veuillez en demander un nouveau.');
            return $this->redirect(route('password.request'));
        }

        return $this->view('auth/reset_password', [
            'metaTitle' => 'Nouveau mot de passe | Élite Business',
            'token' => $token,
            'email' => $email,
        ], 'layouts/minimal');
    }

    public function resetPassword(Request $request): Response
    {
        $token = trim((string) $request->input('token', ''));
        $email = mb_strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');
        $confirmation = (string) $request->input('password_confirmation', '');

        if ($token === '' || !PasswordReset::verifyToken($email, $token)) {
            $this->error('Ce lien de réinitialisation est invalide, déjà utilisé ou expiré.');
            return $this->redirect(route('password.request'));
        }

        if (mb_strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
            $this->error('Politique de sécurité : le mot de passe doit contenir au moins 8 caractères, dont au moins une lettre et un chiffre.');
            return $this->redirect(route('password.reset', ['token' => $token]));
        }

        if (!hash_equals($password, $confirmation)) {
            $this->error('La confirmation du mot de passe ne correspond pas.');
            return $this->redirect(route('password.reset', ['token' => $token]));
        }

        $accountType = PasswordReset::consumeAndUpdatePassword($email, $token, $password);
        if ($accountType === null) {
            $this->error('Impossible de finaliser la réinitialisation. Veuillez demander un nouveau lien.');
            return $this->redirect(route('password.request'));
        }

        $this->success('Votre mot de passe a été mis à jour avec succès. Toutes les anciennes sessions ont été déconnectées par sécurité.');
        return $this->redirect($accountType === 'admin' ? route('admin.login') : route('login'));
    }

    public function logout(Request $request): Response
    {
        Auth::logout();
        $this->success('Vous avez été déconnecté.');
        return $this->redirect(route('home'));
    }
}
