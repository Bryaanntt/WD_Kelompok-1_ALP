<?php

namespace Tests\Feature;

use App\Enums\ReportStatus;
use App\Models\Company;
use App\Models\EmissionCategory;
use App\Models\EmissionEntry;
use App\Models\EmissionFactor;
use App\Models\EmissionReport;
use App\Models\User;
use Database\Seeders\EmissionCategorySeeder;
use Database\Seeders\EmissionFactorSeeder;
use Database\Seeders\RecommendationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebBackendFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            EmissionCategorySeeder::class,
            EmissionFactorSeeder::class,
            RecommendationSeeder::class,
        ]);
    }

    public function test_guest_can_view_public_previews_and_is_redirected_from_protected_routes(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/dasbor')->assertStatus(200)->assertViewIs('dashboard.index');
        $this->get('/target-rekomendasi')->assertStatus(200)->assertViewIs('recommendations.index');
        $this->get('/kalkulator')->assertRedirect();

        $this->get('/profil-perusahaan')->assertRedirect('/masuk');
        $this->post('/kalkulator/entries', [])->assertRedirect('/masuk');
    }

    public function test_web_register_profile_and_calculator_formulas_match_mockups(): void
    {
        // 1. Register akun perusahaan
        $this->post('/daftar', [
            'company_name' => 'PT. Nusantara',
            'industry_sector' => 'Industri Manufaktur',
            'nib' => '1234567890123',
            'company_address' => 'Jl. Jenderal Sudirman Kav. 52-53',
            'postal_code' => '12190',
            'email' => 'budi@nusantara.co.id',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'agree_terms' => '1',
        ])->assertRedirect(route('profile.edit'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('companies', [
            'company_name' => 'PT. Nusantara',
            'nib' => '1234567890123',
            'company_address' => 'Jl. Jenderal Sudirman Kav. 52-53',
            'postal_code' => '12190',
        ]);

        // 2. Lengkapi profil perusahaan -> redirect ke kalkulator
        $this->put('/profil-perusahaan', [
            'company_name' => 'PT. Nusantara',
            'industry_sector' => 'Industri Manufaktur',
            'nib' => '1234567890123',
            'environmental_doc' => 'AMDAL',
            'province' => 'Jawa Barat',
            'industrial_area' => 'Kawasan Industri Cikarang',
            'active_facilities' => 2,
            'annual_capacity_ton' => 50000,
            'employee_count' => 300,
        ])->assertRedirect(route('calculator.index'));

        // 3. Scope 1 Kendaraan Operasional: 1200 L Bensin = 2.772 tCO2e
        $catVehicle = EmissionCategory::query()->where('slug', 'kendaraan-operasional')->firstOrFail();
        $bensin = EmissionFactor::query()->where('name', 'Bensin (Pertalite/Pertamax)')->firstOrFail();

        $this->post('/kalkulator/entries', [
            'period_code' => '2026',
            'category_id' => $catVehicle->id,
            'factor_id' => $bensin->id,
            'title' => 'Mobil dinas direksi',
            'quantity' => 1200,
        ])->assertRedirect();

        // 4. Scope 2 Listrik Kantor (otomatis Grid Jamali): 18500 kWh = 16.095 tCO2e
        $catOffice = EmissionCategory::query()->where('slug', 'listrik-kantor')->firstOrFail();

        $this->post('/kalkulator/entries', [
            'period_code' => '2026',
            'category_id' => $catOffice->id,
            'title' => 'Kantor Pusat & Pabrik Cikarang',
            'quantity' => 18500,
        ])->assertRedirect();

        // 5. Scope 3 Transportasi & Distribusi: 180 ton × 420 km Truk = 7.938 tCO2e
        $catLogistics = EmissionCategory::query()->where('slug', 'transportasi-distribusi')->firstOrFail();
        $truck = EmissionFactor::query()->where('name', 'Truk')->firstOrFail();

        $this->post('/kalkulator/entries', [
            'period_code' => '2026',
            'category_id' => $catLogistics->id,
            'factor_id' => $truck->id,
            'title' => 'Pengiriman Pasokan Masuk',
            'weight_ton' => 180,
            'distance_km' => 420,
        ])->assertRedirect();

        // 6. Scope 3 Perjalanan Bisnis: 24 × 750 × 2 Pesawat = 9.18 tCO2e
        $catBusiness = EmissionCategory::query()->where('slug', 'perjalanan-bisnis')->firstOrFail();
        $plane = EmissionFactor::query()->where('name', 'Pesawat')->firstOrFail();

        $this->post('/kalkulator/entries', [
            'period_code' => '2026',
            'category_id' => $catBusiness->id,
            'factor_id' => $plane->id,
            'title' => 'Dinas Pesawat HRD',
            'trip_count' => 24,
            'avg_distance_km' => 750,
            'people_count' => 2,
        ])->assertRedirect();

        // 7. Scope 3 Perjalanan Karyawan: 120 × 15×2 × 240 × 0.9 Motor = 87.8688 tCO2e
        $catCommute = EmissionCategory::query()->where('slug', 'perjalanan-karyawan')->firstOrFail();
        $motor = EmissionFactor::query()->where('name', 'Motor')->firstOrFail();

        $this->post('/kalkulator/entries', [
            'period_code' => '2026',
            'category_id' => $catCommute->id,
            'factor_id' => $motor->id,
            'title' => 'Komuter Karyawan Motor',
            'employee_count' => 120,
            'one_way_distance_km' => 15,
            'work_days_per_year' => 240,
            'wfh_percentage' => 10,
        ])->assertRedirect();

        $report = EmissionReport::query()->where('period_code', '2026')->firstOrFail();

        $this->assertEqualsWithDelta(2.772, (float) $report->scope1_total, 0.001);
        $this->assertEqualsWithDelta(16.095, (float) $report->scope2_total, 0.001);
        $this->assertEqualsWithDelta(7.938 + 9.18 + 87.8688, (float) $report->scope3_total, 0.001);

        // 8. Finalisasi laporan & cek Dasbor + Rekomendasi
        $this->post(route('calculator.reports.finalize', $report))
            ->assertRedirect(route('dashboard', ['period' => '2026']));

        $this->assertSame(ReportStatus::Final, $report->refresh()->status);

        $this->get('/dasbor?period=2026')
            ->assertStatus(200)
            ->assertViewIs('dashboard.index')
            ->assertViewHas('period_code', '2026');

        $this->get('/target-rekomendasi')
            ->assertStatus(200)
            ->assertViewIs('recommendations.index')
            ->assertViewHas('counts', fn (array $counts): bool => $counts['all'] === 22);
    }

    public function test_company_cannot_modify_or_delete_another_companys_emission_entry(): void
    {
        $userA = User::create([
            'name' => 'Owner A',
            'email' => 'a@company.id',
            'password' => 'Password123',
        ]);
        $companyA = Company::create(['user_id' => $userA->id, 'company_name' => 'PT A', 'profile_completed' => true]);

        $userB = User::create([
            'name' => 'Owner B',
            'email' => 'b@company.id',
            'password' => 'Password123',
        ]);
        Company::create(['user_id' => $userB->id, 'company_name' => 'PT B', 'profile_completed' => true]);

        $category = EmissionCategory::query()->where('slug', 'kendaraan-operasional')->firstOrFail();
        $report = EmissionReport::create([
            'company_id' => $companyA->id,
            'period_code' => '2026',
            'status' => ReportStatus::Draft,
        ]);

        $entry = EmissionEntry::create([
            'emission_report_id' => $report->id,
            'company_id' => $companyA->id,
            'category_id' => $category->id,
            'scope' => 1,
            'title' => 'Mobil PT A',
            'quantity' => 500,
            'unit' => 'liter',
            'emission_factor_used' => 0.00231,
            'co2e_ton' => 1.155,
        ]);

        $this->actingAs($userB)
            ->delete(route('calculator.entries.destroy', $entry))
            ->assertStatus(403);

        $this->actingAs($userB)
            ->post(route('calculator.reports.finalize', $report))
            ->assertStatus(403);

        $this->assertDatabaseHas('emission_entries', ['id' => $entry->id]);
    }
}
