<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegisterRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showRegister(): View|JsonResponse
    {
        $data = [
            'industry_sectors' => (array) config('cmetric.industry_sectors', []),
        ];

        if (view()->exists('auth.register')) {
            return view('auth.register', $data);
        }

        return response()->json([
            'view' => 'auth.register',
            'data' => $data,
        ]);
    }

    public function register(StoreRegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => $validated['company_name'],
                'email' => strtolower($validated['email']),
                'password' => $validated['password'],
                'agree_terms_at' => now(),
            ]);

            Company::create([
                'user_id' => $user->id,
                'company_name' => $validated['company_name'],
                'industry_sector' => $validated['industry_sector'],
                'nib' => $validated['nib'] ?? null,
                'company_address' => $validated['company_address'] ?? null,
                'postal_code' => $validated['postal_code'] ?? null,
                'profile_completed' => false,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('profile.edit')
            ->with('status', 'Akun perusahaan berhasil dibuat. Silakan lengkapi profil perusahaan Anda.');
    }

    public function showLogin(): View|JsonResponse
    {
        if (view()->exists('auth.login')) {
            return view('auth.login');
        }

        return response()->json(['view' => 'auth.login']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt([
            'email' => strtolower($credentials['email']),
            'password' => $credentials['password'],
        ], $remember)) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();
        $user->load('company');

        if (! ($user->company?->profile_completed ?? false)) {
            return redirect()->intended(route('profile.edit'));
        }

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
