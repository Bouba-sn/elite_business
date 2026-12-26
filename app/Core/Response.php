<?php

declare(strict_types=1);

namespace App\Core;

/**
 * HTTP response value object.
 */
final class Response
{
    private array $headers = [];

    public function __construct(private string $content = '', private int $status = 200)
    {
    }

    public static function html(string $content, int $status = 200): self
    {
        return (new self($content, $status))->header('Content-Type', 'text/html; charset=utf-8');
    }

    public static function json(array $data, int $status = 200): self
    {
        return (new self((string) json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $status))
            ->header('Content-Type', 'application/json; charset=utf-8');
    }

    public static function redirect(string $to, int $status = 302): self
    {
        if (!preg_match('#^https?://#', $to)) {
            $to = url($to);
        }
        return (new self('', $status))->header('Location', $to);
    }

    public static function back(): self
    {
        $ref = $_SERVER['HTTP_REFERER'] ?? '';
        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        // Only allow same-host referers (no open redirect)
        if ($ref === '' || parse_url($ref, PHP_URL_HOST) !== ($_SERVER['HTTP_HOST'] ?? $appHost)) {
            $ref = url('/');
        }
        return self::redirect($ref);
    }

    public static function download(string $content, string $filename, string $mime): self
    {
        return (new self($content))
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'attachment; filename="' . preg_replace('/[^A-Za-z0-9._-]/', '_', $filename) . '"');
    }

    public function header(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    public function status(): int
    {
        return $this->status;
    }

    public function content(): string
    {
        return $this->content;
    }

    public function getHeader(string $name): ?string
    {
        return $this->headers[$name] ?? null;
    }

    public function send(): void
    {
        if (!headers_sent()) {
            http_response_code($this->status);
            foreach ($this->headers as $name => $value) {
                header("$name: $value");
            }
        }
        echo $this->content;
    }
}
