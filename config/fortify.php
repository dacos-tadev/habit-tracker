<?php

use Laravel\Fortify\Features;

return [
    'home' => '/',
    'username' => 'email',
    'email' => 'email',
    'lowercase_usernames' => true,
    // Sin limitador con nombre, Fortify aplica el suyo: 5 fallos por minuto.
    'limiters' => [
        'login' => null,
        'verification' => 'verification',
    ],
    'features' => [
        Features::registration(),
        Features::emailVerification(),
    ],
];
