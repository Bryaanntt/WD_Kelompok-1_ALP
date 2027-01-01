<?php

use App\Models\User;

return [

    // Pengaturan guard autentikasi dan broker reset kata sandi default.
    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    // Daftar guard autentikasi aplikasi (web menggunakan session dan provider users).
    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],
    ],

    // Pengaturan sumber data pengguna (provider) yang dipakai oleh guard autentikasi.
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', User::class),
        ],
    ],

    // Pengaturan fitur reset kata sandi (tabel token, masa berlaku 60 menit, dan jeda request).
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    // Batas waktu (detik) sebelum pengguna diminta mengonfirmasi ulang kata sandi (default 3 jam).
    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];
