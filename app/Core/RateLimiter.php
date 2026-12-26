<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Fixed-window rate limiter persisted in the `rate_limits` table.
 * Used for login brute-force protection, contact form, password reset, etc.
 */
final class RateLimiter
{
    public static function tooManyAttempts(string $key, int $maxAttempts): bool
    {
        $row = Database::fetch('SELECT hits, expires_at FROM rate_limits WHERE `key` = :k', ['k' => $key]);
        if (!$row) {
            return false;
        }
        if ((int) $row['expires_at'] < time()) {
            self::clear($key);
            return false;
        }
        return (int) $row['hits'] >= $maxAttempts;
    }

    public static function hit(string $key, int $decaySeconds = 60): int
    {
        $now = time();
        Database::query(
            'INSERT INTO rate_limits (`key`, hits, expires_at) VALUES (:k, 1, :exp)
             ON DUPLICATE KEY UPDATE hits = IF(expires_at < :now, 1, hits + 1),
                                     expires_at = IF(expires_at < :now2, :exp2, expires_at)',
            ['k' => $key, 'exp' => $now + $decaySeconds, 'now' => $now, 'now2' => $now, 'exp2' => $now + $decaySeconds]
        );
        return (int) Database::value('SELECT hits FROM rate_limits WHERE `key` = :k', ['k' => $key]);
    }

    public static function availableIn(string $key): int
    {
        $exp = (int) Database::value('SELECT expires_at FROM rate_limits WHERE `key` = :k', ['k' => $key]);
        return max(0, $exp - time());
    }

    public static function clear(string $key): void
    {
        Database::delete('rate_limits', '`key` = :k', ['k' => $key]);
    }
}
