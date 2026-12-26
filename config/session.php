<?php

use Illuminate\Support\Str;

// Solo lo que cambia respecto al framework: Laravel mezcla este fichero con el suyo.
return [
    // 30 días: es una regla del producto, no depende del entorno.
    'lifetime' => 60 * 24 * 30,

    // La sesión se guarda como JSON, para que un dato manipulado no ejecute código.
    'serialization' => 'json',

    // El framework usa otro nombre: cambiarlo cerraría las sesiones abiertas.
    'cookie' => env('SESSION_COOKIE', Str::slug((string) env('APP_NAME', 'laravel')).'-session'),
];
