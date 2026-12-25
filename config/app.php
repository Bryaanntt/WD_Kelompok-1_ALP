<?php

return [

    // Nama aplikasi yang ditampilkan pada notifikasi dan elemen antarmuka.
    'name' => env('APP_NAME', 'Laravel'),

    // Lingkungan aplikasi saat ini (misalnya local atau production), diatur lewat file .env.
    'env' => env('APP_ENV', 'production'),

    // Mode debug: jika true menampilkan detail pesan error, jika false menampilkan halaman error standar.
    'debug' => (bool) env('APP_DEBUG', false),

    // Alamat URL utama aplikasi untuk pembuatan link otomatis dan perintah Artisan.
    'url' => env('APP_URL', 'http://localhost'),

    // Zona waktu default untuk fungsi tanggal dan waktu PHP.
    'timezone' => 'UTC',

    // Pengaturan bahasa default, bahasa cadangan, dan lokal Faker.
    'locale' => env('APP_LOCALE', 'en'),

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    'faker_locale' => env('APP_FAKER_LOCALE', 'en_US'),

    // Algoritma dan kunci enkripsi utama aplikasi (APP_KEY).
    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    // Pengaturan driver untuk mode pemeliharaan (maintenance mode): file, cache, atau array.
    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];
