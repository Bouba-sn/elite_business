<?php

declare(strict_types=1);

return [
    'enabled' => (bool) env('MAIL_ENABLED', true),
    'host' => env('MAIL_HOST', '127.0.0.1'),
    'port' => (int) env('MAIL_PORT', 1025),
    'username' => env('MAIL_USERNAME', ''),
    'password' => env('MAIL_PASSWORD', ''),
    'encryption' => env('MAIL_ENCRYPTION', ''), // tls, ssl or empty
    'from_address' => env('MAIL_FROM_ADDRESS', 'mbayeboubacar195@gmail.com'),
    'from_name' => env('MAIL_FROM_NAME', 'Elite Business'),
];
