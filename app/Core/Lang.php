<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Translation loader (lang/{locale}.php). Default locale: fr.
 * Adding English only requires creating lang/en.php.
 */
final class Lang
{
    private static array $lines = [];
    private static ?string $locale = null;

    public static function locale(): string
    {
        return self::$locale ??= (string) (Session::get('locale') ?: config('app.locale', 'fr'));
    }

    public static function setLocale(string $locale): void
    {
        if (in_array($locale, (array) config('app.locales', ['fr']), true)) {
            self::$locale = $locale;
            Session::put('locale', $locale);
        }
    }

    public static function get(string $key, array $replace = []): string
    {
        $locale = self::locale();
        if (!isset(self::$lines[$locale])) {
            $file = BASE_PATH . "/lang/$locale.php";
            self::$lines[$locale] = is_file($file) ? require $file : [];
        }
        $line = self::$lines[$locale][$key] ?? null;
        if ($line === null && $locale !== 'fr') {
            self::$lines['fr'] ??= require BASE_PATH . '/lang/fr.php';
            $line = self::$lines['fr'][$key] ?? null;
        }
        $line ??= $key;
        foreach ($replace as $k => $v) {
            $line = str_replace(':' . $k, (string) $v, $line);
        }
        return $line;
    }
}
