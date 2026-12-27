<?php

declare(strict_types=1);

namespace App\Core;

/**
 * HTTP request abstraction.
 */
final class Request
{
    private array $params = [];
    private ?array $json = null;

    public function __construct(
        private array $query,
        private array $body,
        private array $server,
        private array $files,
        private array $cookies,
    ) {
    }

    public static function capture(): self
    {
        return new self($_GET, $_POST, $_SERVER, $_FILES, $_COOKIE);
    }

    public function method(): string
    {
        $method = strtoupper($this->server['REQUEST_METHOD'] ?? 'GET');
        if ($method === 'POST' && isset($this->body['_method'])) {
            $override = strtoupper((string) $this->body['_method']);
            if (in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
                return $override;
            }
        }
        return $method;
    }

    public function path(): string
    {
        $path = parse_url($this->server['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        // Support installation in a sub-folder
        $base = rtrim(str_replace('\\', '/', dirname($this->server['SCRIPT_NAME'] ?? '')), '/');
        if ($base !== '' && $base !== '/' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base)) ?: '/';
        } elseif ($base !== '' && str_ends_with($base, '/public')) {
            $parentBase = rtrim(substr($base, 0, -7), '/');
            if ($parentBase !== '' && str_starts_with($path, $parentBase)) {
                $path = substr($path, strlen($parentBase)) ?: '/';
            }
        }
        $path = '/' . trim(rawurldecode($path), '/');
        if ($path === '/index.php') {
            $path = '/';
        } elseif (str_starts_with($path, '/index.php/')) {
            $path = substr($path, 10) ?: '/';
        }
        return $path;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        $all = $this->all();
        return $all[$key] ?? $default;
    }

    public function str(string $key, string $default = ''): string
    {
        $v = $this->input($key, $default);
        return is_scalar($v) ? trim((string) $v) : $default;
    }

    public function int(string $key, int $default = 0): int
    {
        $v = $this->input($key);
        return is_numeric($v) ? (int) $v : $default;
    }

    public function bool(string $key): bool
    {
        return filter_var($this->input($key, false), FILTER_VALIDATE_BOOLEAN);
    }

    public function arr(string $key): array
    {
        $v = $this->input($key, []);
        return is_array($v) ? $v : [];
    }

    public function query(string $key, mixed $default = null): mixed
    {
        return $this->query[$key] ?? $default;
    }

    public function queryAll(): array
    {
        return $this->query;
    }

    public function all(): array
    {
        return array_merge($this->query, $this->body, $this->json());
    }

    /** Returns only the given keys (protection against mass assignment). */
    public function only(array $keys): array
    {
        $all = $this->all();
        $out = [];
        foreach ($keys as $k) {
            $out[$k] = isset($all[$k]) && is_string($all[$k]) ? trim($all[$k]) : ($all[$k] ?? null);
        }
        return $out;
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->all());
    }

    public function json(): array
    {
        if ($this->json === null) {
            $this->json = [];
            if (str_contains($this->header('Content-Type', ''), 'application/json')) {
                $decoded = json_decode((string) file_get_contents('php://input'), true);
                $this->json = is_array($decoded) ? $decoded : [];
            }
        }
        return $this->json;
    }

    public function file(string $key): ?array
    {
        $f = $this->files[$key] ?? null;
        return is_array($f) && ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE ? $f : null;
    }

    /** Normalises a multiple file input (name[]) into a list of files. */
    public function files(string $key): array
    {
        $f = $this->files[$key] ?? null;
        if (!is_array($f) || !is_array($f['name'] ?? null)) {
            return $this->file($key) ? [$this->file($key)] : [];
        }
        $out = [];
        foreach ($f['name'] as $i => $name) {
            if (($f['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $out[] = [
                'name' => $name,
                'type' => $f['type'][$i],
                'tmp_name' => $f['tmp_name'][$i],
                'error' => $f['error'][$i],
                'size' => $f['size'][$i],
            ];
        }
        return $out;
    }

    public function cookie(string $key, mixed $default = null): mixed
    {
        return $this->cookies[$key] ?? $default;
    }

    public function header(string $name, mixed $default = null): mixed
    {
        $key = 'HTTP_' . strtoupper(str_replace('-', '_', $name));
        if (strcasecmp($name, 'Content-Type') === 0) {
            return $this->server['CONTENT_TYPE'] ?? $this->server[$key] ?? $default;
        }
        return $this->server[$key] ?? $default;
    }

    public function isAjax(): bool
    {
        return $this->header('X-Requested-With') === 'XMLHttpRequest'
            || str_contains((string) $this->header('Accept', ''), 'application/json');
    }

    public function ip(): string
    {
        return (string) ($this->server['REMOTE_ADDR'] ?? '0.0.0.0');
    }

    public function userAgent(): string
    {
        return mb_substr((string) ($this->server['HTTP_USER_AGENT'] ?? ''), 0, 255);
    }

    public function isSecure(): bool
    {
        return (!empty($this->server['HTTPS']) && strtolower((string) $this->server['HTTPS']) !== 'off')
            || strtolower((string) ($this->server['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
            || strtolower((string) ($this->server['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on'
            || str_contains((string) ($this->server['HTTP_CF_VISITOR'] ?? ''), '"https"');
    }

    public function fullUrl(): string
    {
        return rtrim((string) config('app.url'), '/') . ($this->server['REQUEST_URI'] ?? '/');
    }

    public function setParams(array $params): void
    {
        $this->params = $params;
    }

    public function param(string $key, mixed $default = null): mixed
    {
        return $this->params[$key] ?? $default;
    }
}
