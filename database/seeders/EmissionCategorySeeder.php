<?php

namespace Database\Seeders;

use App\Enums\EmissionScope;
use App\Models\EmissionCategory;
use Illuminate\Database\Seeder;

class EmissionCategorySeeder extends Seeder
{
    /**
     * Mengisi 15 kategori resmi emisi karbon untuk Scope 1, 2, dan 3.
     */
    public function run(): void
    {
        $categories = [
            // Scope 1: Emisi Langsung (5 Kategori)
            [
                'scope' => EmissionScope::Scope1->value,
                'step_order' => 1,
                'slug' => 'kendaraan-operasional',
                'name' => 'Kendaraan Operasional',
                'description' => 'Input per kendaraan atau kelompok kendaraan yang dimiliki atau dikendalikan perusahaan.',
                'double_counting_note' => 'Kendaraan pihak ketiga dan perjalanan karyawan dihitung di Scope 3.',
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'step_order' => 2,
                'slug' => 'generator-listrik',
                'name' => 'Generator Listrik',
                'description' => 'Catat konsumsi bahan bakar unit genset atau pembangkit listrik internal perusahaan.',
                'double_counting_note' => 'Listrik dari PLN masuk Scope 2.',
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'step_order' => 3,
                'slug' => 'boiler-mesin-produksi',
                'name' => 'Boiler & Mesin Produksi',
                'description' => 'Catat pembakaran bahan bakar stasioner pada boiler, tungku, oven, atau mesin produksi.',
                'double_counting_note' => 'Konsumsi listrik tidak diisi di sini, gunakan tab Scope 2.',
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'step_order' => 4,
                'slug' => 'proses-industri',
                'name' => 'Proses Industri/Manufaktur',
                'description' => 'Catat emisi langsung dari reaksi kimia atau proses fisik industri.',
                'double_counting_note' => 'Pembakaran bahan bakar tidak diisi di sini, gunakan Boiler & Mesin Produksi.',
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'step_order' => 5,
                'slug' => 'kebocoran-refrigeran',
                'name' => 'Kebocoran Refrigeran',
                'description' => 'Catat pengisian ulang gas pendingin (AC, Chiller, Cold Storage) selama periode pelaporan.',
                'double_counting_note' => 'Isi ulang refrigeran dianggap setara dengan jumlah yang bocor. Listrik untuk AC masuk Scope 2.',
            ],

            // Scope 2: Emisi Tidak Langsung dari Energi (5 Kategori)
            [
                'scope' => EmissionScope::Scope2->value,
                'step_order' => 1,
                'slug' => 'listrik-kantor',
                'name' => 'Listrik Kantor',
                'description' => 'Catat konsumsi listrik PLN untuk area perkantoran, administrasi, dan fasilitas pendukung.',
                'double_counting_note' => 'Isi sesuai tagihan listrik PLN. Listrik dari PLTS milik sendiri tidak dimasukkan di sini.',
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'step_order' => 2,
                'slug' => 'listrik-produksi',
                'name' => 'Listrik Mesin & Fasilitas Produksi',
                'description' => 'Catat konsumsi listrik untuk mesin produksi, lini manufaktur, dan fasilitas pabrik.',
                'double_counting_note' => 'Jangan isi lagi kantor atau pendingin yang sudah ada di meter yang sama. Listrik PLTS milik sendiri tidak dihitung.',
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'step_order' => 3,
                'slug' => 'listrik-pendingin',
                'name' => 'Listrik Sistem Pendingin Gedung',
                'description' => 'Catat konsumsi listrik unit AC sentral atau chiller yang memiliki meter terpisah.',
                'double_counting_note' => 'Jika konsumsi pendingin sudah termasuk dalam tagihan total gedung, jangan diisi lagi di sini. Kebocoran gas pendingin masuk Scope 1.',
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'step_order' => 4,
                'slug' => 'pembelian-uap-panas',
                'name' => 'Pembelian Uap/Panas',
                'description' => 'Catat energi termal berupa uap atau air panas yang dibeli dari pihak eksternal.',
                'double_counting_note' => 'Faktor emisi untuk uap/panas berbeda dengan listrik. Mintalah data dari penyedia energi. Uap dari boiler sendiri masuk Scope 1.',
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'step_order' => 5,
                'slug' => 'pembelian-energi-pendinginan',
                'name' => 'Pembelian Energi Pendinginan',
                'description' => 'Catat energi pendingin (chilled water / district cooling) yang dibeli dari pihak eksternal.',
                'double_counting_note' => 'Isi hanya jika energi pendingin dibeli dari penyedia eksternal. Pendingin yang dioperasikan sendiri dihitung dari listrik di kategori sebelumnya.',
            ],

            // Scope 3: Emisi Tidak Langsung Lainnya (5 dari 15 kategori GHG Protocol)
            [
                'scope' => EmissionScope::Scope3->value,
                'step_order' => 1,
                'slug' => 'barang-jasa-dibeli',
                'name' => 'Barang & Jasa yang Dibeli',
                'description' => 'Catat emisi dari bahan baku, kemasan, bahan pembantu, dan jasa operasional yang dibeli dari pemasok.',
                'double_counting_note' => 'Jangan hitung dua kali. Aktivitas yang sudah dihitung di Scope 1 atau Scope 2 tidak diisi lagi di sini.',
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'step_order' => 2,
                'slug' => 'transportasi-distribusi',
                'name' => 'Transportasi & Distribusi',
                'description' => 'Catat emisi pengiriman logistik pihak ketiga untuk pasokan masuk maupun distribusi keluar.',
                'double_counting_note' => 'Pengiriman dengan armada milik sendiri dihitung di Scope 1. Jangan hitung dua kali aktivitas yang sudah dihitung di Scope 1 atau Scope 2.',
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'step_order' => 3,
                'slug' => 'limbah-operasional',
                'name' => 'Limbah Operasional',
                'description' => 'Catat emisi dari pengolahan limbah padat dan cair yang dikelola pihak ketiga di luar lokasi perusahaan.',
                'double_counting_note' => 'Pembakaran limbah di lokasi sendiri dihitung di Scope 1. Jangan hitung dua kali aktivitas yang sudah dihitung di Scope 1 atau Scope 2.',
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'step_order' => 4,
                'slug' => 'perjalanan-bisnis',
                'name' => 'Perjalanan Bisnis',
                'description' => 'Catat perjalanan dinas karyawan menggunakan transportasi komersial atau kendaraan sewa.',
                'double_counting_note' => 'Kendaraan milik perusahaan dihitung di Scope 1. Jangan hitung dua kali aktivitas yang sudah dihitung di Scope 1 atau Scope 2.',
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'step_order' => 5,
                'slug' => 'perjalanan-karyawan',
                'name' => 'Perjalanan Karyawan',
                'description' => 'Catat emisi komuter harian karyawan dari rumah ke tempat kerja pulang-pergi.',
                'double_counting_note' => 'Bus antar-jemput milik perusahaan masuk Scope 1. Jangan hitung dua kali aktivitas yang sudah dihitung di Scope 1 atau Scope 2.',
            ],
        ];

        foreach ($categories as $category) {
            EmissionCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
