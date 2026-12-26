<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Simple file cache (storage/cache) for settings, menus, counters...
 */
final class Cache
{
    private static array $memory = [];

    public static function remember(string $key, int $ttl, callable $callback): mixed
    {
        if (array_key_exists($key, self::$memory)) {
            return self::$memory[$key];
        }
        $file = self::path($key);
        if (is_file($file)) {
            $data = @unserialize((string) file_get_contents($file), ['allowed_classes' => false]);
            if (is_array($data) && $data['exp'] > time()) {
                return self::$memory[$key] = $data['value'];
            }
        }
        $value = $callback();
        self::put($key, $value, $ttl);
        return $value;
    }

    public static function put(string $key, mixed $value, int $ttl): void
    {
        self::$memory[$key] = $value;
        $dir = BASE_PATH . '/storage/cache';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents(self::path($key), serialize(['exp' => time() + $ttl, 'value' => $value]), LOCK_EX);
    }

    public static function forget(string $key): void
    {
        unset(self::$memory[$key]);
        @unlink(self::path($key));
    }

    public static function flush(): void
    {
        self::$memory = [];
        foreach (glob(BASE_PATH . '/storage/cache/*.cache') ?: [] as $f) {
            @unlink($f);
        }
    }

    private static function path(string $key): string
    {
        return BASE_PATH . '/storage/cache/' . sha1($key) . '.cache';
    }
}
