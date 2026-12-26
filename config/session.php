<?php

declare(strict_types=1);

return [
    'driver' => 'database', // 'database' or 'file'
    'lifetime' => (int) env('SESSION_LIFETIME', 120), // minutes
    'cookie' => 'elite_business_session',
    'secure' => (bool) env('SESSION_SECURE', false),
];
