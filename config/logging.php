<?php

// Solo lo que cambia respecto al framework: Laravel mezcla este fichero con el suyo.
return [
    'channels' => [
        'single' => [
            'driver' => 'single',
            'path' => storage_path('logs/laravel.log'),
            'level' => env('LOG_LEVEL', 'debug'),
            'replace_placeholders' => true,
            // Lo crea quien escriba primero, a veces root (artisan), y Apache tiene que poder escribir.
            'permission' => 0666,
        ],
    ],
];
