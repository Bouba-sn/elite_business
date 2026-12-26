<?php

declare(strict_types=1);

return [
    'auth' => \App\Middleware\AuthMiddleware::class,
    'guest' => \App\Middleware\GuestMiddleware::class,
    'admin' => \App\Middleware\AdminAuthMiddleware::class,
    'permission' => \App\Middleware\PermissionMiddleware::class,
];
