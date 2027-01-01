<?php

use Illuminate\Support\Str;

return [

    // Driver penyimpanan sesi default (file, cookie, database, redis, dll.).
    'driver' => env('SESSION_DRIVER', 'database'),

    // Durasi sesi aktif sebelum kedaluwarsa (menit) dan apakah habis saat browser ditutup.
    'lifetime' => (int) env('SESSION_LIFETIME', 120),

    'expire_on_close' => env('SESSION_EXPIRE_ON_CLOSE', false),

    // Menentukan apakah seluruh data sesi dienkripsi sebelum disimpan.
    'encrypt' => env('SESSION_ENCRYPT', false),

    // Lokasi folder penyimpanan file sesi saat memakai driver file.
    'files' => storage_path('framework/sessions'),

    // Nama koneksi database dan tabel khusus bila memakai driver session database.
    'connection' => env('SESSION_CONNECTION'),

    'table' => env('SESSION_TABLE', 'sessions'),

    // Nama cache store khusus bila memakai driver session berbasis cache.
    'store' => env('SESSION_STORE'),

    // Peluang pembersihan otomatis sesi lama pada setiap request (default 2 dari 100).
    'lottery' => [2, 100],

    // Nama cookie sesi yang dikirim ke browser pengguna.
    'cookie' => env(
        'SESSION_COOKIE',
        Str::slug((string) env('APP_NAME', 'laravel')).'-session'
    ),

    // Path dan domain cakupan berlakunya cookie sesi.
    'path' => env('SESSION_PATH', '/'),

    'domain' => env('SESSION_DOMAIN'),

    // Pengaturan keamanan cookie (khusus HTTPS, HttpOnly agar tidak diakses JS, SameSite anti-CSRF).
    'secure' => env('SESSION_SECURE_COOKIE'),

    'http_only' => env('SESSION_HTTP_ONLY', true),

    'same_site' => env('SESSION_SAME_SITE', 'lax'),

    'partitioned' => env('SESSION_PARTITIONED_COOKIE', false),

    // Format serialisasi data sesi (default JSON agar lebih aman).
    'serialization' => 'json',

];
