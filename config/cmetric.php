<?php

return [

    /*
    |--------------------------------------------------------------------------
    | C-Metric Application API Key
    |--------------------------------------------------------------------------
    |
    | Kunci API bersama yang dikirim melalui header `api_key` oleh aplikasi
    | client resmi (web/mobile) untuk memvalidasi sumber request.
    |
    */

    'api_key' => env('CMETRIC_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Auth Token Lifetimes
    |--------------------------------------------------------------------------
    |
    | Masa aktif token API default (24 jam) dan masa aktif ketika `remember_me`
    | diaktifkan (7 hari sesuai API Specification v1.0).
    |
    */

    'token_ttl_hours' => 24,
    'remember_token_ttl_days' => 7,

    /*
    |--------------------------------------------------------------------------
    | Emission Factors Version
    |--------------------------------------------------------------------------
    */

    'factors_version' => '1',

    /*
    |--------------------------------------------------------------------------
    | Province to Electricity Grid Mapping (KESDM / PLN 2024)
    |--------------------------------------------------------------------------
    |
    | Memetakan provinsi di Indonesia ke wilayah grid listrik PLN agar faktor
    | emisi Scope 2 terpilih otomatis berdasarkan profil perusahaan.
    |
    */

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

    'default_grid_region' => 'Grid Jamali',

];
