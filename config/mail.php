<?php

// Solo lo que cambia respecto al framework: Laravel mezcla este fichero con el suyo.
return [
    // El framework firma como «Example»; los correos llevan el nombre de la aplicación.
    'from' => [
        'address' => env('MAIL_FROM_ADDRESS', 'hello@example.com'),
        'name' => env('MAIL_FROM_NAME', env('APP_NAME', 'Laravel')),
    ],
];
