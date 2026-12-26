<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Customer and administrator authentication state.
 * Customers and admins are stored in separate tables and separate session keys.
 */
final class Auth
{
    private static ?array $user = null;
    private static ?array $admin = null;
    private static ?array $permissions = null;

    // ---- Customers ------------------------------------------------------

    public static function user(): ?array
    {
        if (self::$user === null && ($id = Session::get('user_id'))) {
            self::$user = Database::fetch('SELECT * FROM users WHERE id = :id AND status = "active"', ['id' => (int) $id]);
            if (!self::$user) {
                Session::forget('user_id');
            }
        }
        return self::$user;
    }

    public static function id(): ?int
    {
        return self::user() ? (int) self::$user['id'] : null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Session::put('user_id', (int) $user['id']);
        Csrf::refresh();
        self::$user = null;
        Database::update('users', ['last_login_at' => gmdate('Y-m-d H:i:s')], 'id = :id', ['id' => (int) $user['id']]);
    }

    public static function logout(): void
    {
        Session::forget('user_id');
        Session::regenerate();
        Csrf::refresh();
        self::$user = null;
    }

    public static function refreshUser(): void
    {
        self::$user = null;
    }

    // ---- Administrators -------------------------------------------------

    public static function admin(): ?array
    {
        if (self::$admin === null && ($id = Session::get('admin_id'))) {
            self::$admin = Database::fetch(
                'SELECT a.*, r.name AS role_name, r.slug AS role_slug FROM admins a
                 JOIN roles r ON r.id = a.role_id WHERE a.id = :id AND a.is_active = 1',
                ['id' => (int) $id]
            );
            if (!self::$admin) {
                Session::forget('admin_id');
            }
        }
        return self::$admin;
    }

    public static function adminId(): ?int
    {
        return self::admin() ? (int) self::$admin['id'] : null;
    }

    public static function loginAdmin(array $admin): void
    {
        Session::regenerate();
        Session::put('admin_id', (int) $admin['id']);
        Csrf::refresh();
        self::$admin = null;
        self::$permissions = null;
        Database::update('admins', ['last_login_at' => gmdate('Y-m-d H:i:s')], 'id = :id', ['id' => (int) $admin['id']]);
    }

    public static function logoutAdmin(): void
    {
        Session::forget('admin_id');
        Session::regenerate();
        Csrf::refresh();
        self::$admin = null;
        self::$permissions = null;
    }

    /** @return string[] */
    public static function permissions(): array
    {
        if (self::$permissions === null) {
            $admin = self::admin();
            if (!$admin) {
                return self::$permissions = [];
            }
            if ($admin['role_slug'] === 'super-admin') {
                self::$permissions = ['*'];
            } else {
                self::$permissions = Database::column(
                    'SELECT p.slug FROM permissions p JOIN role_permissions rp ON rp.permission_id = p.id WHERE rp.role_id = :r',
                    ['r' => (int) $admin['role_id']]
                );
            }
        }
        return self::$permissions;
    }

    public static function can(string $permission): bool
    {
        $perms = self::permissions();
        return in_array('*', $perms, true) || in_array($permission, $perms, true);
    }

    /** Test helper: reset cached state between requests. */
    public static function flushCache(): void
    {
        self::$user = null;
        self::$admin = null;
        self::$permissions = null;
    }
}
