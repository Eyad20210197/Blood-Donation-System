<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Initial Administrator Account Configuration
    |--------------------------------------------------------------------------
    |
    | Read initial admin credentials exclusively from environment variables so
    | no password is ever hardcoded in source control.
    |
    */
    'initial_admin' => [
        'name' => env('INITIAL_ADMIN_NAME', 'System Administrator'),
        'email' => env('INITIAL_ADMIN_EMAIL', 'admin@blooddonation.local'),
        'password' => env('INITIAL_ADMIN_PASSWORD'),
        'phone' => env('INITIAL_ADMIN_PHONE', '01000000000'),
    ],
];
