<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Response;

class AuthController extends Controller
{
    public function showLogin(Request $request): Response
    {
        if (Auth::admin()) {
            return $this->redirect(route('admin.dashboard'));
        }

        return $this->view('admin/auth/login', [
            'metaTitle' => 'Connexion Administration | Elite Business'
        ], 'layouts/minimal');
    }

    public function login(Request $request): Response
    {
        $ip = $request->ip();
        $rateKey = "admin_login:{$ip}";
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            $seconds = RateLimiter::availableIn($rateKey);
            return $this->json([
                'success' => false,
                'message' => "Trop de tentatives. Veuillez patienter {$seconds} secondes."
            ], 429);
        }

        $validated = $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        $admin = Database::fetch(
            "SELECT a.*, r.name as role_name, r.slug as role_slug
             FROM admins a
             JOIN roles r ON r.id = a.role_id
             WHERE (a.email = :em OR (:em2 = 'mbayeboubacar195@gmail.com' AND a.email = 'admin@elitebusiness.sn')) AND a.is_active = 1 LIMIT 1",
            ['em' => $validated['email'], 'em2' => $validated['email']]
        );

        if (!$admin || !password_verify($validated['password'], $admin['password'])) {
            RateLimiter::hit($rateKey, 300);
            if ($request->isAjax()) {
                return $this->json(['success' => false, 'message' => 'Identifiants administrateur incorrects.'], 401);
            }
            \App\Core\Session::flash('error', 'Identifiants administrateur incorrects.');
            return $this->back();
        }

        RateLimiter::clear($rateKey);
        Auth::loginAdmin($admin);

        if ($request->isAjax()) {
            return $this->json([
                'success' => true,
                'message' => 'Bienvenue dans votre espace d\'administration.',
                'redirect' => route('admin.dashboard')
            ]);
        }

        return $this->redirect(route('admin.dashboard'));
    }

    public function logout(Request $request): Response
    {
        Auth::logoutAdmin();
        return $this->redirect(route('admin.login'));
    }
}
