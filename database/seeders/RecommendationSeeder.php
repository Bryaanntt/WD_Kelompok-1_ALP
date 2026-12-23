<?php

namespace Database\Seeders;

use App\Enums\EmissionScope;
use App\Enums\RecommendationPriority;
use App\Models\EmissionCategory;
use App\Models\Recommendation;
use Illuminate\Database\Seeder;

class RecommendationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /** @var array<string, int> $categoryIds */
        $categoryIds = EmissionCategory::query()->pluck('id', 'slug')->all();

        $recommendations = [
            // =================================================================
            // SCOPE 1 — EMISI LANGSUNG (5/5 Kategori Tercakup)
            // =================================================================
            [
                'scope' => EmissionScope::Scope1->value,
                'category_slug' => 'kendaraan-operasional',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Optimasi Rute Armada & Transisi Kendaraan Listrik Operasional',
                'description' => 'Menerapkan penjadwalan rute efisien, pelatihan eco-driving, dan peremajaan bertahap mobil dinas serta armada pabrik menuju kendaraan listrik atau hybrid.',
                'default_reduction_percent' => 18.00,
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'category_slug' => 'kendaraan-operasional',
                'priority' => RecommendationPriority::Low->value,
                'title' => 'Audit Konsumsi BBM & Pemeliharaan Berkala Mesin Armada',
                'description' => 'Melakukan servis rutin mesin, pengecekan tekanan ban, dan pemantauan rasio liter/km tiap unit kendaraan untuk menekan pemborosan bahan bakar fosil.',
                'default_reduction_percent' => 8.00,
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'category_slug' => 'generator-listrik',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Optimalisasi Beban Genset & Penggunaan Biodiesel (B35/B40)',
                'description' => 'Mengurangi jam operasi genset pada beban rendah, menerapkan sinkronisasi beban, serta beralih ke campuran biodiesel bersertifikat untuk menurunkan emisi pembakaran solar.',
                'default_reduction_percent' => 16.00,
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'category_slug' => 'boiler-mesin-produksi',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Pemeliharaan Berkala Boiler & Efisiensi Pembakaran',
                'description' => 'Kalibrasi rasio udara-bahan bakar pada boiler produksi setiap kuartal untuk menjaga efisiensi termal dan mengurangi pemborosan solar.',
                'default_reduction_percent' => 15.00,
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'category_slug' => 'boiler-mesin-produksi',
                'priority' => RecommendationPriority::High->value,
                'title' => 'Pemasangan Heat Recovery (Economizer) & Konversi Bahan Bakar Boiler',
                'description' => 'Memanfaatkan kembali panas gas buang cerobong untuk pemanasan awal air umpan boiler serta transisi bertahap dari batubara atau solar ke gas alam atau biomassa.',
                'default_reduction_percent' => 22.00,
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'category_slug' => 'proses-industri',
                'priority' => RecommendationPriority::High->value,
                'title' => 'Substitusi Bahan Baku Rendah Karbon & Optimasi Proses Reaksi',
                'description' => 'Mengganti sebagian bahan baku beremisi reaksi tinggi dengan material alternatif/daur ulang serta menstabilkan parameter suhu dan tekanan reaksi manufaktur.',
                'default_reduction_percent' => 20.00,
            ],
            [
                'scope' => EmissionScope::Scope1->value,
                'category_slug' => 'kebocoran-refrigeran',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Deteksi Dini Kebocoran & Migrasi Refrigeran Rendah GWP',
                'description' => 'Inspeksi rutin kebocoran pipa AC, chiller, dan cold storage serta transisi bertahap dari refrigeran GWP tinggi (R-410A/R-404A) ke R-32 atau refrigeran ramah lingkungan.',
                'default_reduction_percent' => 30.00,
            ],

            // =================================================================
            // SCOPE 2 — EMISI TIDAK LANGSUNG DARI ENERGI (5/5 Kategori Tercakup)
            // =================================================================
            [
                'scope' => EmissionScope::Scope2->value,
                'category_slug' => 'listrik-produksi',
                'priority' => RecommendationPriority::High->value,
                'title' => 'Pemasangan PLTS Atap untuk 30% Beban Listrik Pabrik',
                'description' => 'Listrik pabrik menyumbang porsi besar emisi energi. Mengalihkan sebagian daya siang hari ke panel surya menurunkan ketergantungan listrik PLN secara signifikan.',
                'default_reduction_percent' => 25.00,
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'category_slug' => 'listrik-produksi',
                'priority' => RecommendationPriority::High->value,
                'title' => 'Pemasangan Variable Speed Drive (VSD) pada Motor & Mesin Produksi',
                'description' => 'Mengatur putaran motor listrik, pompa, fan, dan kompresor sesuai beban produksi aktual untuk memangkas pemborosan daya listrik di lini manufaktur.',
                'default_reduction_percent' => 15.00,
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'category_slug' => 'listrik-produksi',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Pembelian Sertifikat Energi Terbarukan (REC PLN)',
                'description' => 'Memanfaatkan layanan Renewable Energy Certificate (REC) PLN untuk memastikan sebagian konsumsi listrik pabrik berasal dari pembangkit energi terbarukan.',
                'default_reduction_percent' => 20.00,
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'category_slug' => 'listrik-kantor',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Audit Pencahayaan LED & Sensor Otomatis HVAC Gudang',
                'description' => 'Mengganti lampu konvensional dengan LED industri serta memasang pengatur suhu otomatis dan sensor gerak di area kantor dan penyimpanan.',
                'default_reduction_percent' => 12.00,
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'category_slug' => 'listrik-pendingin',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Optimasi Setpoint Chiller & Pemeliharaan Kondensor AC Sentral',
                'description' => 'Menaikkan setpoint suhu pendingin 1–2°C secara terukur, membersihkan koil kondensor secara rutin, dan menjadwalkan operasi chiller sesuai jam kerja gedung.',
                'default_reduction_percent' => 14.00,
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'category_slug' => 'pembelian-uap-panas',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Perbaikan Insulasi Pipa Uap & Pengurangan Kebocoran Steam Trap',
                'description' => 'Melakukan audit berkala steam trap dan melapisi ulang insulasi termal pada pipa distribusi uap guna menekan kehilangan energi panas yang dibeli dari penyedia eksternal.',
                'default_reduction_percent' => 18.00,
            ],
            [
                'scope' => EmissionScope::Scope2->value,
                'category_slug' => 'pembelian-energi-pendinginan',
                'priority' => RecommendationPriority::Low->value,
                'title' => 'Audit Penukar Panas & Efisiensi Beban District Cooling',
                'description' => 'Memperbaiki insulasi ruang berpendingin serta mengkalibrasi katup aliran chilled water agar pembelian energi pendinginan (MWh termal) lebih hemat.',
                'default_reduction_percent' => 12.00,
            ],

            // =================================================================
            // SCOPE 3 — EMISI TIDAK LANGSUNG RANTAI NILAI (5/5 Kategori Tercakup)
            // =================================================================
            [
                'scope' => EmissionScope::Scope3->value,
                'category_slug' => 'barang-jasa-dibeli',
                'priority' => RecommendationPriority::High->value,
                'title' => 'Pemilihan Pemasok Rendah Karbon & Bahan Baku Daur Ulang',
                'description' => 'Memprioritaskan pemasok yang memiliki praktik produksi rendah emisi serta meningkatkan proporsi bahan baku atau kemasan berbahan daur ulang.',
                'default_reduction_percent' => 18.00,
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'category_slug' => 'barang-jasa-dibeli',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Reduksi Berat Kemasan & Pengadaan Berkelanjutan',
                'description' => 'Mengoptimalkan desain kemasan agar lebih ringan tanpa mengurangi keamanan produk serta menambahkan kriteria jejak karbon dalam evaluasi vendor.',
                'default_reduction_percent' => 10.00,
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'category_slug' => 'transportasi-distribusi',
                'priority' => RecommendationPriority::Medium->value,
                'title' => 'Konsolidasi Muatan Logistik & Pemilihan Pemasok Lokal',
                'description' => 'Meningkatkan utilitas kapasitas truk ekspedisi agar mengurangi pengiriman muatan parsial serta memprioritaskan pemasok di radius kawasan industri terdekat.',
                'default_reduction_percent' => 14.00,
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'category_slug' => 'transportasi-distribusi',
                'priority' => RecommendationPriority::Low->value,
                'title' => 'Peralihan Moda Logistik Jarak Jauh ke Kereta atau Kapal Kargo',
                'description' => 'Mengalihkan sebagian pengiriman jarak jauh dari truk atau pesawat kargo ke moda kereta api dan kapal laut yang memiliki intensitas emisi per ton-km jauh lebih rendah.',
                'default_reduction_percent' => 25.00,
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'category_slug' => 'limbah-operasional',
                'priority' => RecommendationPriority::Low->value,
                'title' => 'Pemilahan Limbah Industri & Kemitraan Daur Ulang',
                'description' => 'Mengurangi volume limbah padat yang berakhir di TPA melalui program daur ulang kemasan dan material sisa bersama mitra lokal.',
                'default_reduction_percent' => 20.00,
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'category_slug' => 'limbah-operasional',
                'priority' => RecommendationPriority::Low->value,
                'title' => 'Pengomposan Limbah Organik & Program Zero Waste to Landfill',
                'description' => 'Mengolah limbah organik menjadi kompos atau pakan alternatif serta mengurangi scrap produksi agar timbulan limbah ke TPA turun signifikan.',
                'default_reduction_percent' => 25.00,
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'category_slug' => 'perjalanan-bisnis',
                'priority' => RecommendationPriority::Low->value,
                'title' => 'Kebijakan Rapat Daring & Prioritas Kereta Api untuk Dinas Domestik',
                'description' => 'Mengganti pertemuan rutin luar kota dengan konferensi video serta mengutamakan perjalanan dinas menggunakan kereta api dibanding penerbangan jarak pendek.',
                'default_reduction_percent' => 30.00,
            ],
            [
                'scope' => EmissionScope::Scope3->value,
                'category_slug' => 'perjalanan-karyawan',
                'priority' => RecommendationPriority::Low->value,
                'title' => 'Kebijakan Kerja Fleksibel & Program Carpooling Karyawan',
                'description' => 'Mendorong skema kerja hibrida (WFH) untuk staf non-operasional pabrik serta menyediakan fasilitas berbagi tumpangan atau insentif transportasi umum.',
                'default_reduction_percent' => 15.00,
            ],
        ];

        foreach ($recommendations as $item) {
            Recommendation::updateOrCreate(
                ['title' => $item['title']],
                [
                    'scope' => $item['scope'],
                    'category_id' => $categoryIds[$item['category_slug']] ?? null,
                    'priority' => $item['priority'],
                    'description' => $item['description'],
                    'default_reduction_percent' => $item['default_reduction_percent'],
                    'is_active' => true,
                ]
            );
        }
    }
}
