<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// Controller API untuk urusan daftar akun, login, dan logout yang terhubung ke tabel users, companies, dan api_tokens
class AuthController extends Controller
{
    // POST /api/register - simpan akun baru ke tabel users sekaligus buat baris awal di tabel companies
    public function register(Request $request): JsonResponse
    {
        $picName = trim((string) $request->input('pic_name', ''));
        $email = strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');
        $passwordConfirm = (string) $request->input('password_confirm', '');

        if ($picName === '' || $email === '' || $password === '' || $passwordConfirm === '') {
            return response()->json(['error' => 'Please provide all required fields.'], 400);
        }

        if (strlen($password) < 8 || preg_match('/[A-Z]/', $password) !== 1 || preg_match('/[0-9]/', $password) !== 1) {
            return response()->json([
                'error' => 'Password must be at least 8 characters with uppercase letters and numbers.',
            ], 400);
        }

        if ($password !== $passwordConfirm) {
            return response()->json(['error' => 'Password confirmation does not match.'], 400);
        }

        $agreeTerms = filter_var($request->input('agree_terms'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($agreeTerms !== true) {
            return response()->json(['error' => 'You must agree to the reporting terms.'], 400);
        }

        // Cek dulu di tabel users supaya tidak ada email yang terdaftar ganda
        if (User::query()->where('email', $email)->exists()) {
            return response()->json(['error' => 'Email is already registered.'], 409);
        }

        // Pakai transaksi database supaya data users dan companies tersimpan bersamaan dengan aman
        DB::transaction(function () use ($request, $picName, $email, $password): void {
            $user = User::create([
                'name' => $picName,
                'email' => $email,
                'password' => $password,
                'agree_terms_at' => now(),
            ]);

            Company::create([
                'user_id' => $user->id,
                'company_name' => $request->filled('company_name') ? trim((string) $request->input('company_name')) : null,
                'industry_sector' => $request->filled('industry_sector') ? trim((string) $request->input('industry_sector')) : null,
                'profile_completed' => false,
            ]);
        });

        return response()->json(['message' => 'Registration successful.'], 201);
    }

    // POST /api/login - cocokkan email & password di tabel users lalu buat auth_key di tabel api_tokens
    public function login(Request $request): JsonResponse
    {
        $email = strtolower(trim((string) $request->input('email', '')));
        $password = (string) $request->input('password', '');

        if ($email === '') {
            return response()->json(['error' => 'Please provide email.'], 400);
        }

        if ($password === '') {
            return response()->json(['error' => 'Please provide password.'], 400);
        }

        $user = User::query()->with('company')->where('email', $email)->first();

        if ($user === null || ! Hash::check($password, $user->password)) {
            return response()->json(['error' => 'Incorrect email or password.'], 401);
        }

        // Buat token baru dan simpan hash-nya ke tabel api_tokens
        $rememberMe = filter_var($request->input('remember_me', false), FILTER_VALIDATE_BOOLEAN);
        $authKey = ApiToken::createForUser($user, $rememberMe);

        return response()->json([
            'auth_key' => $authKey,
            'profile_completed' => (bool) ($user->company?->profile_completed ?? false),
        ], 200);
    }

    // POST /api/logout - hapus token aktif dari tabel api_tokens
    public function logout(Request $request): JsonResponse
    {
        /** @var ApiToken|null $apiToken */
        $apiToken = $request->attributes->get('api_token');
        $apiToken?->delete();

        return response()->json(['message' => 'Logged out.'], 200);
    }
}
