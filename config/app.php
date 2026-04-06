<?php

return [
    'name' => env('APP_NAME', 'DailyScope News'),
    'url' => env('APP_URL', 'http://localhost'),
    'environment' => env('APP_ENV', 'development'),
    'debug' => filter_var(env('APP_DEBUG', 'true'), FILTER_VALIDATE_BOOL),
    'timezone' => env('APP_TIMEZONE', 'UTC'),
    'demo_mode' => filter_var(env('APP_DEMO_MODE', 'true'), FILTER_VALIDATE_BOOL),
    'comments_enabled' => filter_var(env('COMMENTS_ENABLED', 'true'), FILTER_VALIDATE_BOOL),
    'admin_email' => env('ADMIN_EMAIL', 'admin@example.com'),
    'admin_password' => env('ADMIN_PASSWORD', 'password'),
];
