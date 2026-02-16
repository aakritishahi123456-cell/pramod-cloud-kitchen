<?php

return [
    'default' => env('APP_ENV', 'production'),
    'production' => [
        'driver' => 'log',
        'level' => 'error',
        'path' => storage_path('logs/laravel.log'),
    ],
    'local' => [
        'driver' => 'single',
        'path' => storage_path('logs/laravel.log'),
        'level' => 'debug',
    ],
    'testing' => [
        'driver' => 'single',
        'path' => storage_path('logs/laravel.log'),
        'level' => 'debug',
    ],
];
