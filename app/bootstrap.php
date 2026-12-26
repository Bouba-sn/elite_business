<?php

declare(strict_types=1);

/**
 * Application bootstrap: autoloading, environment, configuration, error handling.
 * Shared by the web front controller (public/index.php), the CLI (cli.php) and tests.
 */

define('BASE_PATH', dirname(__DIR__));
define('APP_START', microtime(true));

// PSR-4 autoloader (works with or without Composer)
if (is_file(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
} else {
    spl_autoload_register(static function (string $class): void {
        $prefixes = ['App\\' => BASE_PATH . '/app/', 'Tests\\' => BASE_PATH . '/tests/'];
        foreach ($prefixes as $prefix => $dir) {
            if (str_starts_with($class, $prefix)) {
                $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
                if (is_file($file)) {
                    require $file;
                }
                return;
            }
        }
    });
    require_once BASE_PATH . '/app/Helpers/functions.php';
}

App\Core\Env::load(BASE_PATH . '/.env');
App\Core\Config::load(BASE_PATH . '/config');

date_default_timezone_set((string) config('app.timezone', 'Africa/Dakar'));
mb_internal_encoding('UTF-8');

App\Core\ErrorHandler::register((bool) config('app.debug', false));
