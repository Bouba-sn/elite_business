<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\Cache;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Lang;
use App\Core\Session;

if (!function_exists('config')) {
    function config(string $key, mixed $default = null): mixed
    {
        return Config::get($key, $default);
    }
}

if (!function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        return App\Core\Env::get($key, $default);
    }
}

if (!function_exists('app')) {
    function app(): App\Core\App
    {
        global $app;
        return $app;
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('is_https_request')) {
    function is_https_request(): bool
    {
        if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
            return true;
        }
        if (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https') {
            return true;
        }
        if (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on') {
            return true;
        }
        if (str_contains((string) ($_SERVER['HTTP_CF_VISITOR'] ?? ''), '"https"')) {
            return true;
        }
        $appUrl = (string) config('app.url', '');
        if (str_starts_with($appUrl, 'https://')) {
            $appHost = (string) parse_url($appUrl, PHP_URL_HOST);
            $curHost = (string) ($_SERVER['HTTP_HOST'] ?? '');
            if ($appHost !== '' && strcasecmp($appHost, explode(':', $curHost)[0]) === 0) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('url')) {
    function url(string $path = '', array $query = []): string
    {
        if (isset($_SERVER['HTTP_HOST'])) {
            $scheme = is_https_request() ? 'https' : 'http';
            $host = $_SERVER['HTTP_HOST'];
            $scriptDir = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
            $reqPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

            // When root .htaccess rewrites / -> public/index.php (e.g. InfinityFree htdocs/),
            // strip the internal /public suffix unless the browser actually requested /public/...
            if ($scriptDir === 'public' && !str_starts_with($reqPath, '/public/')) {
                $scriptDir = '';
            } elseif (str_ends_with($scriptDir, '/public')) {
                $withoutPublic = substr($scriptDir, 0, -7);
                if (!str_starts_with($reqPath, '/' . $scriptDir . '/')) {
                    $scriptDir = $withoutPublic;
                }
            }

            $base = $scheme . '://' . $host . ($scriptDir !== '' ? '/' . $scriptDir : '');
        } else {
            $base = rtrim((string) config('app.url', 'http://localhost:8000'), '/');
        }

        $path = '/' . ltrim($path, '/');
        if (!empty($query)) {
            $path .= '?' . http_build_query($query);
        }
        return $base . $path;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $clean = ltrim($path, '/');
        $resolved = url('assets/' . $clean);
        if (!str_contains($clean, '?') && defined('BASE_PATH')) {
            $diskPath = BASE_PATH . '/public/assets/' . $clean;
            if (!is_file($diskPath)) {
                $diskPath = BASE_PATH . '/assets/' . $clean;
            }
            if (is_file($diskPath)) {
                $mtime = filemtime($diskPath);
                if ($mtime !== false) {
                    return $resolved . '?v=' . $mtime;
                }
            }
        }
        return $resolved;
    }
}

if (!function_exists('route')) {
    function route(string $name, array $params = []): string
    {
        $path = App\Core\Router::instance()->urlFor($name, $params);
        return url($path);
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Csrf::token();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('method_field')) {
    function method_field(string $method): string
    {
        return '<input type="hidden" name="_method" value="' . e(strtoupper($method)) . '">';
    }
}

if (!function_exists('session')) {
    function session(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return Session::class;
        }
        return Session::get($key, $default);
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $default = null): mixed
    {
        return Session::getFlash($key, $default);
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        $old = Session::getFlash('_old_input', []);
        return $old[$key] ?? $default;
    }
}

if (!function_exists('errors')) {
    function errors(): array
    {
        return Session::getFlash('_errors', []);
    }
}

if (!function_exists('error')) {
    function error(string $key): ?string
    {
        $errs = errors();
        return $errs[$key] ?? null;
    }
}

if (!function_exists('auth')) {
    function auth(): ?array
    {
        return Auth::user();
    }
}

if (!function_exists('admin_auth')) {
    function admin_auth(): ?array
    {
        return Auth::admin();
    }
}

if (!function_exists('can')) {
    function can(string $permission): bool
    {
        return Auth::can($permission);
    }
}

if (!function_exists('format_price')) {
    function format_price(float|int|string|null $amount, string $currency = 'FCFA'): string
    {
        $val = number_format((float) ($amount ?? 0), 0, ',', ' ');
        return $val . ' ' . $currency;
    }
}

if (!function_exists('trans')) {
    function trans(string $key, array $replace = []): string
    {
        return Lang::get($key, $replace);
    }
}

if (!function_exists('__')) {
    function __(string $key, array $replace = []): string
    {
        return Lang::get($key, $replace);
    }
}

if (!function_exists('slugify')) {
    function slugify(string $text): string
    {
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text) ?: $text;
        $text = preg_replace('~[^\\pL\d]+~u', '-', $text);
        $text = trim($text, '-');
        $text = preg_replace('~-+~', '-', $text);
        return strtolower($text ?: 'n-a');
    }
}

if (!function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting.{$key}", 3600, function () use ($key, $default) {
            try {
                $val = App\Core\Database::value('SELECT `value` FROM `settings` WHERE `key` = :k', ['k' => $key]);
                return $val !== null ? $val : $default;
            } catch (\Throwable) {
                return $default;
            }
        });
    }
}

if (!function_exists('wave_payment_url')) {
    function wave_payment_url(): string
    {
        return (string) (setting('wave_payment_url') ?: config('app.wave_payment_url', 'https://pay.wave.com/m/M_sn_SJSi_uN37zrJ/c/sn/'));
    }
}

if (!function_exists('whatsapp_number')) {
    function whatsapp_number(): string
    {
        return (string) (setting('whatsapp_number') ?: config('app.whatsapp_number', '221774731493'));
    }
}

if (!function_exists('whatsapp_url')) {
    function whatsapp_url(string $text = ''): string
    {
        $num = whatsapp_number();
        $url = 'https://wa.me/' . preg_replace('/\D/', '', $num);
        if ($text !== '') {
            $url .= '?text=' . urlencode($text);
        }
        return $url;
    }
}
