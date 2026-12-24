<?php

namespace Tests\Feature;

use App\Models\ApiToken;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthAndProfileTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function apiHeaders(?string $authKey = null): array
    {
        $headers = [
            'api_key' => 'test-api-key',
            'Accept' => 'application/json',
        ];

        if ($authKey !== null) {
            $headers['auth_key'] = $authKey;
        }

        return $headers;
    }

    public function test_api_requests_reject_missing_and_invalid_api_keys(): void
    {
        $this->postJson('/api/login', [])
            ->assertStatus(403)
            ->assertExactJson(['error' => 'API key is missing.']);

        $this->withHeaders(['api_key' => 'wrong-key'])
            ->postJson('/api/login', [])
            ->assertStatus(401)
            ->assertExactJson(['error' => 'Invalid API key.']);
    }

    public function test_register_validates_all_api_spec_rules_and_creates_account(): void
    {
        $headers = $this->apiHeaders();

        $this->withHeaders($headers)
            ->postJson('/api/register', ['email' => 'pic@company.co.id'])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Please provide all required fields.']);

        $this->withHeaders($headers)
            ->postJson('/api/register', [
                'pic_name' => 'Andi',
                'email' => 'pic@company.co.id',
                'password' => 'weakpass',
                'password_confirm' => 'weakpass',
                'agree_terms' => true,
            ])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Password must be at least 8 characters with uppercase letters and numbers.']);

        $this->withHeaders($headers)
            ->postJson('/api/register', [
                'pic_name' => 'Andi',
                'email' => 'pic@company.co.id',
                'password' => 'StrongPass1',
                'password_confirm' => 'DifferentPass1',
                'agree_terms' => true,
            ])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Password confirmation does not match.']);

        $this->withHeaders($headers)
            ->postJson('/api/register', [
                'pic_name' => 'Andi',
                'email' => 'pic@company.co.id',
                'password' => 'StrongPass1',
                'password_confirm' => 'StrongPass1',
                'agree_terms' => false,
            ])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'You must agree to the reporting terms.']);

        $this->withHeaders($headers)
            ->postJson('/api/register', [
                'pic_name' => 'Andi',
                'email' => 'pic@company.co.id',
                'password' => 'StrongPass1',
                'password_confirm' => 'StrongPass1',
                'agree_terms' => true,
            ])
            ->assertStatus(201)
            ->assertExactJson(['message' => 'Registration successful.']);

        $this->assertDatabaseHas('users', ['email' => 'pic@company.co.id', 'name' => 'Andi']);

        $this->withHeaders($headers)
            ->postJson('/api/register', [
                'pic_name' => 'Andi',
                'email' => 'pic@company.co.id',
                'password' => 'StrongPass1',
                'password_confirm' => 'StrongPass1',
                'agree_terms' => true,
            ])
            ->assertStatus(409)
            ->assertExactJson(['error' => 'Email is already registered.']);
    }

    public function test_login_issues_auth_key_with_remember_me_and_logout_revokes_it(): void
    {
        $user = User::create([
            'name' => 'PIC User',
            'email' => 'login@company.co.id',
            'password' => 'Password123',
        ]);
        Company::create(['user_id' => $user->id, 'profile_completed' => false]);

        $this->withHeaders($this->apiHeaders())
            ->postJson('/api/login', ['password' => 'Password123'])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Please provide email.']);

        $this->withHeaders($this->apiHeaders())
            ->postJson('/api/login', ['email' => 'login@company.co.id'])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Please provide password.']);

        $this->withHeaders($this->apiHeaders())
            ->postJson('/api/login', ['email' => 'login@company.co.id', 'password' => 'WrongPass1'])
            ->assertStatus(401)
            ->assertExactJson(['error' => 'Incorrect email or password.']);

        $loginResponse = $this->withHeaders($this->apiHeaders())
            ->postJson('/api/login', [
                'email' => 'login@company.co.id',
                'password' => 'Password123',
                'remember_me' => true,
            ])
            ->assertStatus(200)
            ->assertJsonStructure(['auth_key', 'profile_completed'])
            ->assertJson(['profile_completed' => false]);

        $authKey = (string) $loginResponse->json('auth_key');
        $storedToken = ApiToken::query()->where('user_id', $user->id)->firstOrFail();

        $this->assertTrue($storedToken->remember_me);
        $this->assertTrue($storedToken->expires_at->greaterThan(now()->addDays(6)));

        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/logout')
            ->assertStatus(200)
            ->assertExactJson(['message' => 'Logged out.']);

        $this->withHeaders($this->apiHeaders($authKey))
            ->getJson('/api/profile')
            ->assertStatus(401)
            ->assertExactJson(['error' => 'Invalid Auth key.']);
    }

    public function test_profile_endpoints_validate_nib_and_map_province_to_grid_region(): void
    {
        $user = User::create([
            'name' => 'Andi Pratama',
            'email' => 'makassar@company.co.id',
            'password' => 'Password123',
        ]);
        $authKey = ApiToken::issueFor($user);

        $this->withHeaders($this->apiHeaders($authKey))
            ->getJson('/api/profile')
            ->assertStatus(404)
            ->assertExactJson(['error' => 'Company profile not found.']);

        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/profile', ['nib' => '1234567890123'])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Please provide company_name.']);

        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/profile', [
                'company_name' => 'PT Petrokimia Nusantara Tbk',
                'nib' => '12345',
                'environmental_doc' => 'AMDAL',
            ])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'NIB must be 13 digits.']);

        $this->withHeaders($this->apiHeaders($authKey))
            ->postJson('/api/profile', [
                'company_name' => 'PT Petrokimia Nusantara Tbk',
                'nib' => '1234567890123',
                'environmental_doc' => 'INVALID',
            ])
            ->assertStatus(400)
            ->assertExactJson(['error' => 'Invalid environmental_doc.']);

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
            ->assertJson([
                'company_name' => 'PT Petrokimia Nusantara Tbk',
                'industry_sector' => 'Industri Kimia',
                'nib' => '1234567890123',
                'environmental_doc' => 'AMDAL',
                'province' => 'Sulawesi Selatan',
                'grid_region' => 'Grid Sulawesi',
                'industrial_area' => 'Kawasan Industri Makassar',
                'active_facilities' => 2,
                'annual_capacity_ton' => 50000,
                'employee_count' => 300,
            ]);
    }
}
