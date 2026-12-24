<?php

namespace Tests\Feature;

use App\Enums\EnvironmentalDocument;
use App\Models\ApiToken;
use App\Models\Company;
use App\Models\EmissionFactor;
use App\Models\Recommendation;
use App\Models\User;
use Database\Seeders\EmissionCategorySeeder;
use Database\Seeders\EmissionFactorSeeder;
use Database\Seeders\RecommendationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiEmissionFlowTest extends TestCase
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

    /**
     * @return array{user: User, company: Company, headers: array<string, string>}
     */
    private function createAuthenticatedCompany(string $email, string $province = 'Sulawesi Selatan'): array
    {
        $user = User::create([
            'name' => 'PIC '.$email,
            'email' => $email,
            'password' => 'Password123',
            'agree_terms_at' => now(),
        ]);

        $company = Company::create([
            'user_id' => $user->id,
            'company_name' => 'PT '.$email,
            'industry_sector' => 'Industri Kimia',
            'nib' => '1234567890123',
            'environmental_doc' => EnvironmentalDocument::Amdal,
            'province' => $province,
            'grid_region' => Company::resolveGridRegion($province),
            'employee_count' => 300,
            'profile_completed' => true,
        ]);

        $authKey = ApiToken::issueFor($user);

        return [
            'user' => $user,
            'company' => $company,
            'headers' => [
                'api_key' => 'test-api-key',
                'auth_key' => $authKey,
                'Accept' => 'application/json',
            ],
        ];
    }

    public function test_factors_endpoint_auto_selects_grid_by_company_province_and_lists_15_categories(): void
    {
        $makassar = $this->createAuthenticatedCompany('makassar@cmetric.id', 'Sulawesi Selatan');
        $cikarang = $this->createAuthenticatedCompany('cikarang@cmetric.id', 'Jawa Barat');

        $sulawesiResponse = $this->withHeaders($makassar['headers'])
            ->getJson('/api/factors?scope=2')
            ->assertStatus(200)
            ->assertJson(['grid_region' => 'Grid Sulawesi', 'version' => '1']);

        $sulawesiNames = collect($sulawesiResponse->json('factors'))->pluck('name')->all();
        $this->assertContains('Listrik Grid Sulawesi', $sulawesiNames);
        $this->assertNotContains('Listrik Grid Jamali (Jawa-Madura-Bali)', $sulawesiNames);

        $jamaliResponse = $this->withHeaders($cikarang['headers'])
            ->getJson('/api/factors?scope=2')
            ->assertStatus(200)
            ->assertJson(['grid_region' => 'Grid Jamali']);

        $jamaliNames = collect($jamaliResponse->json('factors'))->pluck('name')->all();
        $this->assertContains('Listrik Grid Jamali (Jawa-Madura-Bali)', $jamaliNames);

        $this->withHeaders($makassar['headers'])
            ->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJsonCount(15, 'categories');
    }

    public function test_calculate_and_save_period_enforce_server_recalculation_and_final_lock(): void
    {
        $account = $this->createAuthenticatedCompany('calc@cmetric.id', 'Jawa Barat');
        $solar = EmissionFactor::query()->where('name', 'Solar')->firstOrFail();
        $grid = EmissionFactor::query()->where('region', 'Grid Jamali')->firstOrFail();
        $waste = EmissionFactor::query()->where('name', 'Limbah Padat Campuran (TPA/Landfill)')->firstOrFail();

        // Validasi error 400
        $this->withHeaders($account['headers'])
            ->postJson('/api/emissions/calculate', ['entries' => []])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Please specify period.']);

        $this->withHeaders($account['headers'])
            ->postJson('/api/emissions/calculate', ['period' => '2026-Q1', 'entries' => []])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Entries must not be empty.']);

        $this->withHeaders($account['headers'])
            ->postJson('/api/emissions/calculate', [
                'period' => '2026-Q1',
                'entries' => [['scope' => 1, 'factor_id' => 99999, 'quantity' => 100]],
            ])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Invalid factor_id.']);

        $this->withHeaders($account['headers'])
            ->postJson('/api/emissions/calculate', [
                'period' => '2026-Q1',
                'entries' => [['scope' => 1, 'factor_id' => $solar->id, 'quantity' => 0]],
            ])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Quantity must be a positive number.']);

        // Calculate valid tanpa menyimpan
        $entriesPayload = [
            ['scope' => 1, 'facility' => 'Boiler Utama', 'factor_id' => $solar->id, 'quantity' => 1500, 'data_quality' => 'measured'],
            ['scope' => 2, 'facility' => 'Pabrik Utama', 'factor_id' => $grid->id, 'quantity' => 100000, 'data_quality' => 'measured'],
            ['scope' => 3, 'facility' => 'Limbah Pabrik', 'factor_id' => $waste->id, 'quantity' => 41, 'data_quality' => 'estimated'],
        ];

        $this->withHeaders($account['headers'])
            ->postJson('/api/emissions/calculate', [
                'period' => '2026-Q1',
                'entries' => $entriesPayload,
            ])
            ->assertStatus(200)
            ->assertJson([
                'period' => '2026-Q1',
                'scope1' => 4.02,
                'scope2' => 87.0,
                'scope3' => 20.5,
                'total' => 111.52,
                'intensity_per_fte' => round(111.52 / 300, 3),
            ]);

        $this->assertDatabaseCount('emission_reports', 0);

        // Save sebagai draft (201)
        $this->withHeaders($account['headers'])
            ->postJson('/api/emissions/save', [
                'period' => '2026-Q1',
                'status' => 'draft',
                'entries' => $entriesPayload,
            ])
            ->assertStatus(201)
            ->assertExactJson([
                'message' => 'Period saved.',
                'period' => '2026-Q1',
                'total' => 111.52,
            ]);

        // Update draft menjadi final (201, menimpa draft lama)
        $this->withHeaders($account['headers'])
            ->postJson('/api/emissions/save', [
                'period' => '2026-Q1',
                'status' => 'final',
                'entries' => [
                    ['scope' => 1, 'facility' => 'Boiler Utama', 'factor_id' => $solar->id, 'quantity' => 2000, 'data_quality' => 'measured'],
                ],
            ])
            ->assertStatus(201)
            ->assertExactJson([
                'message' => 'Period saved.',
                'period' => '2026-Q1',
                'total' => 5.36,
            ]);

        // Mencoba mengubah periode yang sudah final harus ditolak 409
        $this->withHeaders($account['headers'])
            ->postJson('/api/emissions/save', [
                'period' => '2026-Q1',
                'status' => 'draft',
                'entries' => $entriesPayload,
            ])
            ->assertStatus(409)
            ->assertExactJson(['error' => 'Period is already final and cannot be changed.']);
    }

    public function test_dashboard_history_recommendations_and_tenant_isolation(): void
    {
        $companyA = $this->createAuthenticatedCompany('companya@cmetric.id', 'Jawa Barat');
        $companyB = $this->createAuthenticatedCompany('companyb@cmetric.id', 'Sulawesi Selatan');

        $grid = EmissionFactor::query()->where('region', 'Grid Jamali')->firstOrFail();

        $this->withHeaders($companyA['headers'])
            ->postJson('/api/emissions/save', [
                'period' => '2026',
                'status' => 'final',
                'entries' => [
                    ['scope' => 2, 'facility' => 'Lini Produksi A', 'factor_id' => $grid->id, 'quantity' => 142000, 'data_quality' => 'measured'],
                ],
            ])
            ->assertStatus(201);

        // Company A melihat datanya di dashboard & history
        $this->withHeaders($companyA['headers'])
            ->getJson('/api/dashboard?period=2026')
            ->assertStatus(200)
            ->assertJsonPath('period_code', '2026')
            ->assertJsonPath('summary.total_co2e', 123.54)
            ->assertJsonPath('summary.scope2.percent', 100)
            ->assertJsonCount(12, 'monthly_trend');

        $this->withHeaders($companyA['headers'])
            ->getJson('/api/history')
            ->assertStatus(200)
            ->assertJsonCount(1, 'history');

        // Company B tidak boleh melihat data Company A (isolasi tenant)
        $this->withHeaders($companyB['headers'])
            ->getJson('/api/history')
            ->assertStatus(200)
            ->assertJsonCount(0, 'history');

        // Rekomendasi mengembalikan seluruh 22 item & dapat diterapkan
        $this->withHeaders($companyA['headers'])
            ->getJson('/api/recommendations')
            ->assertStatus(200)
            ->assertJsonPath('counts.all', 22)
            ->assertJsonPath('counts.planned', 0);

        $recommendation = Recommendation::query()->firstOrFail();

        $this->withHeaders($companyA['headers'])
            ->postJson("/api/recommendations/{$recommendation->id}/apply", [
                'status' => 'in_progress',
                'notes' => 'Target implementasi Q3 2026',
            ])
            ->assertStatus(200)
            ->assertJsonPath('status', 'in_progress');

        $this->withHeaders($companyA['headers'])
            ->getJson('/api/recommendations?scope=planned')
            ->assertStatus(200)
            ->assertJsonPath('counts.planned', 1)
            ->assertJsonCount(1, 'recommendations');
    }
}
