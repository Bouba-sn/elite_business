<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Elite Business'),
    'env' => env('APP_ENV', 'production'),
    'debug' => (bool) env('APP_DEBUG', false),
    'url' => env('APP_URL', 'http://localhost:8000'),
    'timezone' => env('APP_TIMEZONE', 'Africa/Dakar'),
    'locale' => env('APP_LOCALE', 'fr'),
    'locales' => ['fr', 'en'],
    'currency' => 'FCFA',
    'currency_symbol' => 'FCFA',
    'whatsapp_number' => env('WHATSAPP_NUMBER', '221774731493'),
    'wave_payment_url' => env('WAVE_PAYMENT_URL', 'https://pay.wave.com/m/M_sn_SJSi_uN37zrJ/c/sn/'),
];
