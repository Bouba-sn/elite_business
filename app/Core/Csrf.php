<?php

declare(strict_types=1);

namespace App\Core;

/**
 * CSRF token generation and verification (synchronizer token pattern).
 */
final class Csrf
{
    public static function token(): string
    {
        $token = Session::get('_csrf_token');
        if (!is_string($token) || strlen($token) !== 64) {
            $token = bin2hex(random_bytes(32));
            Session::put('_csrf_token', $token);
        }
        return $token;
    }

    public static function verify(?string $token): bool
    {
        $expected = Session::get('_csrf_token');
        return is_string($token) && is_string($expected) && hash_equals($expected, $token);
    }

    public static function refresh(): void
    {
        Session::put('_csrf_token', bin2hex(random_bytes(32)));
    }
}
