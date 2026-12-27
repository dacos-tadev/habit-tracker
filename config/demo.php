<?php

// Contraseñas de las dos cuentas de `php artisan db:seed`. Van en .env, no en el código.
return [
    'password' => env('DEMO_PASSWORD'),
    'perf_password' => env('PERF_PASSWORD'),
];
