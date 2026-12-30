<?php

namespace Tests\Feature;

use App\Models\EmissionFactor;
use Database\Seeders\EmissionCategorySeeder;
use Database\Seeders\EmissionFactorSeeder;
use Database\Seeders\RecommendationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Test alur utama REST API untuk memastikan keamanan header dan penyimpanan database berjalan benar
class ApiFlowTest extends TestCase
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
     * @return array<string, string>
     */
    private function apiHeaders(?string $authKey = null): array
    {
        $headers = [
            'Accept' => 'application/json',
            'api_key' => 'test-api-key',
        ];

        if ($authKey !== null) {
            $headers['auth_key'] = $authKey;
        }

        return $headers;
    }

    public function test_api_blocks_missing_or_invalid_keys(): void
    {
        $this->postJson('/api/login', [])
            ->assertStatus(403)
            ->assertExactJson(['error' => 'API key is missing.']);

        $this->withHeaders(['api_key' => 'salah'])
            ->postJson('/api/login', [])
            ->assertStatus(401)
            ->assertExactJson(['error' => 'Invalid API key.']);

        $this->withHeaders($this->apiHeaders())
            ->getJson('/api/profile')
            ->assertStatus(401)
            ->assertExactJson(['error' => 'Invalid Auth key.']);
    }

    public function test_complete_api_database_flow(): void
    {
        // 1. Register akun baru -> tersimpan di tabel users & companies
        $this->withHeaders($this->apiHeaders())
            ->postJson('/api/register', [
                'pic_name' => 'Bryant ESG',
                'email' => 'bryant@cmetric.test',
                'password' => 'Password123',
                'password_confirm' => 'Password123',
                'agree_terms' => true,
            ])
            ->assertStatus(201)
            ->assertExactJson(['message' => 'Registration successful.']);

        $this->assertDatabaseHas('users', ['email' => 'bryant@cmetric.test']);

        // 2. Login -> dapat auth_key dan tersimpan di tabel api_tokens
        $login = $this->withHeaders($this->apiHeaders())
            ->postJson('/api/login', [
                'email' => 'bryant@cmetric.test',
                'password' => 'Password123',
                'remember_me' => true,
            ])
            ->assertStatus(200)
            ->assertJsonStructure(['auth_key', 'profile_completed']);

        $authKey = (string) $login->json('auth_key');

        // 3. Simpan & baca profil perusahaan -> tersimpan di tabel companies
        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/profile', [
                'company_name' => 'PT Petrokimia Nusantara Tbk',
                'industry_sector' => 'Industri Kimia',
                'nib' => '1234567890123',
                'environmental_doc' => 'AMDAL',
                'province' => 'Sulawesi Selatan',
                'industrial_area' => 'Kawasan Industri Makassar',
                'active_facilities' => 2,
                'annual_capacity_ton' => 50000,
                'employee_count' => 300,
            ])
            ->assertStatus(200)
            ->assertExactJson(['message' => 'Profile saved.']);

        $this->withHeaders($this->apiHeaders($authKey))
            ->getJson('/api/profile')
            ->assertStatus(200)
            ->assertJsonPath('company_name', 'PT Petrokimia Nusantara Tbk')
            ->assertJsonPath('province', 'Sulawesi Selatan');

        // 4. Ambil daftar faktor emisi dari tabel emission_factors
        $this->withHeaders($this->apiHeaders($authKey))
            ->getJson('/api/factors?scope=1')
            ->assertStatus(200)
            ->assertJsonPath('version', '1');

        $solar = EmissionFactor::query()->where('name', 'Solar (Diesel/Dexlite)')->firstOrFail();

        $entries = [
            [
                'scope' => 1,
                'facility' => 'Boiler Utama',
                'factor_id' => $solar->id,
                'quantity' => 1000,
                'data_quality' => 'measured',
            ],
        ];

        // 5. Hitung estimasi tanpa simpan ke database
        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/emissions/calculate', [
                'period' => '2026-Q1',
                'entries' => $entries,
            ])
            ->assertStatus(200)
            ->assertJsonPath('period', '2026-Q1');

        $this->assertDatabaseCount('emission_reports', 0);

        // 6. Simpan periode (draft lalu final -> jika sudah final ditolak 409)
        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/emissions/save', [
                'period' => '2026-Q1',
                'status' => 'draft',
                'entries' => $entries,
            ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Period saved.');

        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/emissions/save', [
                'period' => '2026-Q1',
                'status' => 'final',
                'entries' => $entries,
            ])
            ->assertStatus(201);

        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/emissions/save', [
                'period' => '2026-Q1',
                'status' => 'draft',
                'entries' => $entries,
            ])
            ->assertStatus(409);

        // 7. Cek dasbor, riwayat, dan rekomendasi dari database
        $this->withHeaders($this->apiHeaders($authKey))
            ->getJson('/api/dashboard?period=2026-Q1')
            ->assertStatus(200)
            ->assertJsonPath('period_code', '2026-Q1');

        $this->withHeaders($this->apiHeaders($authKey))
            ->getJson('/api/history')
            ->assertStatus(200)
            ->assertJsonCount(1, 'history');

        $this->withHeaders($this->apiHeaders($authKey))
            ->getJson('/api/recommendations?scope=1')
            ->assertStatus(200)
            ->assertJsonPath('counts.all', 22);

        // 8. Logout -> hapus token dari tabel api_tokens sehingga tidak bisa dipakai lagi
        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/logout')
            ->assertStatus(200);

        $this->withHeaders($this->apiHeaders($authKey))
            ->getJson('/api/profile')
            ->assertStatus(401);
    }
}
