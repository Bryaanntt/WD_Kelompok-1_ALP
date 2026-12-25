<?php

return [

    // Kunci API bersama yang dikirim lewat header `api_key` oleh client resmi untuk memvalidasi sumber request.
    'api_key' => env('CMETRIC_API_KEY'),

    // Masa aktif token API default (dalam jam) dan saat opsi "Ingat Saya" aktif (7 hari sesuai API Spec).
    'token_ttl_hours' => 24,
    'remember_token_ttl_days' => 7,

    // Versi acuan master faktor emisi yang dikirim pada respons API.
    'factors_version' => '1',

    // Pemetaan provinsi di Indonesia ke wilayah Grid PLN (KESDM / PLN 2024) untuk faktor emisi listrik Scope 2.
    'province_grid_map' => [
        'DKI Jakarta' => 'Grid Jamali',
        'Banten' => 'Grid Jamali',
        'Jawa Barat' => 'Grid Jamali',
        'Jawa Tengah' => 'Grid Jamali',
        'DI Yogyakarta' => 'Grid Jamali',
        'Jawa Timur' => 'Grid Jamali',
        'Bali' => 'Grid Jamali',
        'Aceh' => 'Grid Sumatera',
        'Sumatera Utara' => 'Grid Sumatera',
        'Sumatera Barat' => 'Grid Sumatera',
        'Riau' => 'Grid Sumatera',
        'Kepulauan Riau' => 'Grid Sumatera',
        'Jambi' => 'Grid Sumatera',
        'Bengkulu' => 'Grid Sumatera',
        'Sumatera Selatan' => 'Grid Sumatera',
        'Kepulauan Bangka Belitung' => 'Grid Sumatera',
        'Lampung' => 'Grid Sumatera',
        'Kalimantan Barat' => 'Grid Kalimantan',
        'Kalimantan Tengah' => 'Grid Kalimantan',
        'Kalimantan Selatan' => 'Grid Kalimantan',
        'Kalimantan Timur' => 'Grid Kalimantan',
        'Kalimantan Utara' => 'Grid Kalimantan',
        'Sulawesi Selatan' => 'Grid Sulawesi',
        'Sulawesi Barat' => 'Grid Sulawesi',
        'Sulawesi Tenggara' => 'Grid Sulawesi',
        'Sulawesi Tengah' => 'Grid Sulawesi',
        'Sulawesi Utara' => 'Grid Sulawesi',
        'Gorontalo' => 'Grid Sulawesi',
        'Nusa Tenggara Barat' => 'Grid Nusa Tenggara',
        'Nusa Tenggara Timur' => 'Grid Nusa Tenggara',
        'Maluku' => 'Grid Maluku-Papua',
        'Maluku Utara' => 'Grid Maluku-Papua',
        'Papua' => 'Grid Maluku-Papua',
        'Papua Barat' => 'Grid Maluku-Papua',
    ],

    // Grid bawaan jika provinsi perusahaan belum diisi atau tidak ditemukan di daftar.
    'default_grid_region' => 'Grid Jamali',

];
