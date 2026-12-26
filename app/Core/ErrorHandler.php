<?php

declare(strict_types=1);

namespace App\Core;

use Throwable;

/**
 * Converts PHP errors to exceptions, logs them and renders a friendly error page.
 */
final class ErrorHandler
{
    private static bool $debug = false;

    public static function register(bool $debug): void
    {
        self::$debug = $debug;
        error_reporting(E_ALL);
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');

        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }
            throw new \ErrorException($message, 0, $severity, $file, $line);
        });

        set_exception_handler([self::class, 'handle']);
    }

    public static function handle(Throwable $e): void
    {
        Logger::error($e->getMessage(), [
            'exception' => $e::class,
            'file' => $e->getFile() . ':' . $e->getLine(),
            'url' => $_SERVER['REQUEST_URI'] ?? 'cli',
        ]);

        if (PHP_SAPI === 'cli') {
            fwrite(STDERR, '[' . $e::class . '] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL);
            if (self::$debug) {
                fwrite(STDERR, $e->getTraceAsString() . PHP_EOL);
            }
            exit(1);
        }

        $status = $e instanceof HttpException ? $e->getStatus() : 500;
        if (!headers_sent()) {
            http_response_code($status);
        }

        $wantsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
            || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';

        if ($wantsJson) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'message' => $status === 500 && !self::$debug ? 'Une erreur interne est survenue.' : $e->getMessage(),
            ]);
            return;
        }

        if (self::$debug && $status === 500) {
            echo '<pre style="padding:24px;font:13px/1.5 monospace;background:#111;color:#f5f5f5;white-space:pre-wrap">'
                . htmlspecialchars($e::class . ': ' . $e->getMessage() . "\n\n" . $e->getFile() . ':' . $e->getLine() . "\n\n" . $e->getTraceAsString())
                . '</pre>';
            return;
        }

        try {
            echo View::render('errors/' . (in_array($status, [403, 404, 419, 429], true) ? $status : 500), [
                'status' => $status,
                'message' => $e instanceof HttpException ? $e->getMessage() : '',
            ], 'layouts/minimal');
        } catch (Throwable) {
            echo '<h1>Erreur ' . $status . '</h1>';
        }
    }
}
