<?php

namespace Database\Seeders;

use App\Enums\DataQuality;
use App\Enums\EmissionScope;
use App\Enums\EnvironmentalDocument;
use App\Enums\RecommendationStatus;
use App\Enums\ReportStatus;
use App\Models\Company;
use App\Models\CompanyRecommendation;
use App\Models\CompanyTarget;
use App\Models\EmissionCategory;
use App\Models\EmissionEntry;
use App\Models\EmissionFactor;
use App\Models\EmissionReport;
use App\Models\Recommendation;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoCompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedPtNusantara();
        $this->seedPtPetrokimiaMakassar();
    }

    private function seedPtNusantara(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'hse@ptnusantara.co.id'],
            [
                'name' => 'Budi Santoso',
                'password' => 'Password123',
                'agree_terms_at' => now(),
            ]
        );

        $company = Company::updateOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => 'PT. Nusantara',
                'industry_sector' => 'Industri Manufaktur',
                'nib' => '1234567890123',
                'environmental_doc' => EnvironmentalDocument::Amdal,
                'province' => 'Jawa Barat',
                'grid_region' => Company::resolveGridRegion('Jawa Barat'),
                'industrial_area' => 'Kawasan Industri Cikarang',
                'active_facilities' => 2,
                'annual_capacity_ton' => 50000,
                'employee_count' => 300,
                'profile_completed' => true,
            ]
        );

        // Baseline tahun 2025 (Final) agar persentase perbandingan di Dasbor 2026 langsung terhitung
        EmissionReport::updateOrCreate(
            [
                'company_id' => $company->id,
                'period_code' => '2025',
            ],
            [
                'period_start' => '2025-01-01',
                'period_end' => '2025-12-31',
                'status' => ReportStatus::Final,
                'scope1_total' => 115.0000,
                'scope2_total' => 260.0000,
                'scope3_total' => 175.0000,
                'total_co2e' => 550.0000,
                'intensity_per_fte' => round(550 / 300, 4),
            ]
        );

        // Laporan aktif tahun 2026 (Draft) berisi contoh nyata dari seluruh mockup kalkulator
        $report2026 = EmissionReport::updateOrCreate(
            [
                'company_id' => $company->id,
                'period_code' => '2026',
            ],
            [
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'status' => ReportStatus::Draft,
            ]
        );

        $categories = EmissionCategory::query()->pluck('id', 'slug');
        $factors = EmissionFactor::query()->get();

        $findFactor = fn (string $name): ?EmissionFactor => $factors->firstWhere('name', $name);

        $sampleEntries = [
            [
                'category_id' => $categories['kendaraan-operasional'],
                'factor_id' => $findFactor('Bensin (Pertalite/Pertamax)')?->id,
                'scope' => EmissionScope::Scope1->value,
                'title' => 'Mobil dinas direksi',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 1200,
                'unit' => 'liter',
                'emission_factor_used' => 0.00231,
                'factor_source' => 'IPCC 2006 / KLHK',
                'co2e_ton' => 2.7720,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'vehicle_type' => 'Mobil penumpang',
                    'unit_count' => 5,
                    'ownership' => 'Milik sendiri',
                ],
            ],
            [
                'category_id' => $categories['generator-listrik'],
                'factor_id' => $findFactor('Solar Genset')?->id,
                'scope' => EmissionScope::Scope1->value,
                'title' => 'Genset Utama Gedung Produksi A',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 2000,
                'unit' => 'liter',
                'emission_factor_used' => 0.00268,
                'factor_source' => 'IPCC 2006 / KLHK',
                'co2e_ton' => 5.3600,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'generator_function' => 'Utama',
                ],
            ],
            [
                'category_id' => $categories['boiler-mesin-produksi'],
                'factor_id' => $findFactor('Solar')?->id,
                'scope' => EmissionScope::Scope1->value,
                'title' => 'Boiler Uap Line 1',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 5000,
                'unit' => 'liter',
                'emission_factor_used' => 0.00268,
                'factor_source' => 'IPCC 2006 / KLHK',
                'co2e_ton' => 13.4000,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'equipment_type' => 'Boiler',
                ],
            ],
            [
                'category_id' => $categories['proses-industri'],
                'factor_id' => $findFactor('Produksi Klinker / Semen')?->id,
                'scope' => EmissionScope::Scope1->value,
                'title' => 'Kalsinasi Unit Klinker',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 100,
                'unit' => 'ton',
                'emission_factor_used' => 0.52,
                'factor_source' => 'IPCC 2006 Vol. 3',
                'co2e_ton' => 52.0000,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'process_type' => 'Produksi Klinker / Semen',
                ],
            ],
            [
                'category_id' => $categories['kebocoran-refrigeran'],
                'factor_id' => $findFactor('R-410A')?->id,
                'scope' => EmissionScope::Scope1->value,
                'title' => 'AC Gedung Kantor & Produksi',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 5,
                'unit' => 'kg',
                'emission_factor_used' => 2.088,
                'factor_source' => 'IPCC AR4',
                'co2e_ton' => 10.4400,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'equipment_type' => 'AC',
                    'unit_count' => 12,
                    'refrigerant_type' => 'R-410A',
                ],
            ],
            [
                'category_id' => $categories['listrik-kantor'],
                'factor_id' => $findFactor('Listrik Grid Jamali (Jawa-Madura-Bali)')?->id,
                'scope' => EmissionScope::Scope2->value,
                'title' => 'Kantor Pusat & Pabrik Cikarang',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 18500,
                'unit' => 'kWh',
                'emission_factor_used' => 0.00087,
                'factor_source' => 'KESDM / PLN 2024',
                'co2e_ton' => 16.0950,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'location' => 'Kantor Pusat & Pabrik Cikarang',
                    'data_source' => 'Tagihan PLN',
                ],
            ],
            [
                'category_id' => $categories['listrik-produksi'],
                'factor_id' => $findFactor('Listrik Grid Jamali (Jawa-Madura-Bali)')?->id,
                'scope' => EmissionScope::Scope2->value,
                'title' => 'Lini Produksi A & Ruang Mesin',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 142000,
                'unit' => 'kWh',
                'emission_factor_used' => 0.00087,
                'factor_source' => 'KESDM / PLN 2024',
                'co2e_ton' => 123.5400,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'location' => 'Kantor Pusat & Pabrik Cikarang',
                    'data_source' => 'Tagihan PLN',
                    'includes_office_and_cooling' => false,
                ],
            ],
            [
                'category_id' => $categories['listrik-pendingin'],
                'factor_id' => $findFactor('Listrik Grid Jamali (Jawa-Madura-Bali)')?->id,
                'scope' => EmissionScope::Scope2->value,
                'title' => 'Chiller Sentral Gedung Utama',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 34500,
                'unit' => 'kWh',
                'emission_factor_used' => 0.00087,
                'factor_source' => 'KESDM / PLN 2024',
                'co2e_ton' => 30.0150,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'location' => 'Kantor Pusat & Pabrik Cikarang',
                    'measurement_method' => 'Sub-meter terpisah',
                ],
            ],
            [
                'category_id' => $categories['pembelian-uap-panas'],
                'factor_id' => $findFactor('Uap Industri')?->id,
                'scope' => EmissionScope::Scope2->value,
                'title' => 'PT Energi Uap Kawasan Industri',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 200,
                'unit' => 'ton uap',
                'emission_factor_used' => 0.21,
                'factor_source' => 'Sertifikat Emisi Penyedia Uap 2026',
                'co2e_ton' => 42.0000,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'energy_type' => 'Uap',
                ],
            ],
            [
                'category_id' => $categories['pembelian-energi-pendinginan'],
                'factor_id' => $findFactor('Air Dingin / Chilled Water')?->id,
                'scope' => EmissionScope::Scope2->value,
                'title' => 'PT District Cooling Nusantara',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 120,
                'unit' => 'MWh termal',
                'emission_factor_used' => 0.18,
                'factor_source' => 'Data Faktor Emisi Penyedia District Cooling',
                'co2e_ton' => 21.6000,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'energy_type' => 'Air Dingin/Chilled Water',
                ],
            ],
            [
                'category_id' => $categories['barang-jasa-dibeli'],
                'factor_id' => $findFactor('Biji Plastik PP')?->id,
                'scope' => EmissionScope::Scope3->value,
                'title' => 'Biji Plastik PP',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 25,
                'unit' => 'ton',
                'emission_factor_used' => 1.85,
                'factor_source' => 'DEFRA / Ecoinvent 2024',
                'co2e_ton' => 46.2500,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'group' => 'Bahan baku',
                    'supplier_name' => 'PT Polimer Nusantara',
                    'data_source' => 'Faktur pembelian pemasok',
                ],
            ],
            [
                'category_id' => $categories['transportasi-distribusi'],
                'factor_id' => $findFactor('Truk')?->id,
                'scope' => EmissionScope::Scope3->value,
                'title' => 'Pengiriman Pasokan Masuk (Truk)',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 75600,
                'unit' => 'ton-km',
                'emission_factor_used' => 0.000105,
                'factor_source' => 'DEFRA 2024',
                'co2e_ton' => 7.9380,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'direction' => 'Hulu/Pasokan masuk',
                    'mode' => 'Truk',
                    'weight_ton' => 180,
                    'distance_km' => 420,
                    'data_source' => 'Surat jalan ekspedisi',
                ],
            ],
            [
                'category_id' => $categories['limbah-operasional'],
                'factor_id' => $findFactor('Plastik (TPA/Landfill)')?->id,
                'scope' => EmissionScope::Scope3->value,
                'title' => 'Limbah Plastik Pabrik',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 14,
                'unit' => 'ton',
                'emission_factor_used' => 0.46,
                'factor_source' => 'IPCC / DEFRA 2024',
                'co2e_ton' => 6.4400,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'waste_type' => 'Plastik',
                    'treatment_method' => 'TPA/Landfill',
                    'data_source' => 'Manifest pengangkutan limbah',
                ],
            ],
            [
                'category_id' => $categories['perjalanan-bisnis'],
                'factor_id' => $findFactor('Pesawat')?->id,
                'scope' => EmissionScope::Scope3->value,
                'title' => 'Perjalanan Dinas Pesawat',
                'data_quality' => DataQuality::Measured->value,
                'quantity' => 36000,
                'unit' => 'pkm',
                'emission_factor_used' => 0.000255,
                'factor_source' => 'DEFRA 2024',
                'co2e_ton' => 9.1800,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'mode' => 'Pesawat',
                    'trip_count' => 24,
                    'avg_distance_km' => 750,
                    'people_count' => 2,
                    'data_source' => 'Laporan reimburse & tiket dinas HRD',
                ],
            ],
            [
                'category_id' => $categories['perjalanan-karyawan'],
                'factor_id' => $findFactor('Motor')?->id,
                'scope' => EmissionScope::Scope3->value,
                'title' => 'Komuter Harian Karyawan (Motor)',
                'data_quality' => DataQuality::Estimated->value,
                'quantity' => 777600,
                'unit' => 'km',
                'emission_factor_used' => 0.000113,
                'factor_source' => 'DEFRA 2024',
                'co2e_ton' => 87.8688,
                'period_start' => '2026-01-01',
                'period_end' => '2026-12-31',
                'metadata' => [
                    'employee_count' => 120,
                    'mode' => 'Motor',
                    'one_way_distance_km' => 15,
                    'work_days_per_year' => 240,
                    'wfh_percentage' => 10,
                    'data_source' => 'Survei komuter & data HRD',
                ],
            ],
        ];

        foreach ($sampleEntries as $entry) {
            EmissionEntry::updateOrCreate(
                [
                    'emission_report_id' => $report2026->id,
                    'company_id' => $company->id,
                    'title' => $entry['title'],
                ],
                $entry
            );
        }

        $scope1 = (float) $report2026->entries()->where('scope', 1)->sum('co2e_ton');
        $scope2 = (float) $report2026->entries()->where('scope', 2)->sum('co2e_ton');
        $scope3 = (float) $report2026->entries()->where('scope', 3)->sum('co2e_ton');
        $total = $scope1 + $scope2 + $scope3;

        $report2026->update([
            'scope1_total' => $scope1,
            'scope2_total' => $scope2,
            'scope3_total' => $scope3,
            'total_co2e' => $total,
            'intensity_per_fte' => round($total / $company->employee_count, 4),
        ]);

        // Contoh rencana aksi aktif seperti di mockup Rekomendasi
        $plts = Recommendation::query()
            ->where('title', 'Pemasangan PLTS Atap untuk 30% Beban Listrik Pabrik')
            ->first();

        if ($plts !== null) {
            CompanyRecommendation::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'recommendation_id' => $plts->id,
                ],
                [
                    'status' => RecommendationStatus::InProgress,
                    'estimated_reduction_tco2e' => round(123.54 * 0.25, 2),
                    'applied_at' => now(),
                ]
            );
        }

        $boiler = Recommendation::query()
            ->where('title', 'Pemeliharaan Berkala Boiler & Efisiensi Pembakaran')
            ->first();

        if ($boiler !== null) {
            CompanyRecommendation::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'recommendation_id' => $boiler->id,
                ],
                [
                    'status' => RecommendationStatus::InEvaluation,
                    'estimated_reduction_tco2e' => round(13.40 * 0.15, 2),
                    'applied_at' => now(),
                ]
            );
        }

        CompanyTarget::updateOrCreate(
            [
                'company_id' => $company->id,
                'target_year' => 2030,
            ],
            [
                'baseline_year' => 2025,
                'baseline_co2e' => 550.0000,
                'target_reduction_percent' => 29.00,
                'target_co2e' => round(550 * 0.71, 4),
            ]
        );
    }

    /**
     * Contoh akun kedua sesuai API Specification Doc (Kawasan Industri Makassar — Grid Sulawesi).
     */
    private function seedPtPetrokimiaMakassar(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'esg@petrokimianusantara.co.id'],
            [
                'name' => 'Andi Pratama',
                'password' => 'Password123',
                'agree_terms_at' => now(),
            ]
        );

        Company::updateOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => 'PT Petrokimia Nusantara Tbk',
                'industry_sector' => 'Industri Kimia',
                'nib' => '1234567890123',
                'environmental_doc' => EnvironmentalDocument::Amdal,
                'province' => 'Sulawesi Selatan',
                'grid_region' => Company::resolveGridRegion('Sulawesi Selatan'),
                'industrial_area' => 'Kawasan Industri Makassar',
                'active_facilities' => 2,
                'annual_capacity_ton' => 50000,
                'employee_count' => 300,
                'profile_completed' => true,
            ]
        );
    }
}
