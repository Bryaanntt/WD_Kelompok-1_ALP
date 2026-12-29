<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyProfileController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EmissionController;
use App\Http\Controllers\Api\EmissionFactorController;
use App\Http\Controllers\Api\RecommendationController;
use Illuminate\Support\Facades\Route;

// Semua route API wajib membawa header api_key sebagai akses masuk aplikasi resmi
Route::middleware('verify.api.key')->name('api.')->group(function (): void {
    // Autentikasi awal (belum punya auth_key): simpan akun ke tabel users & buat token di api_tokens
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // Endpoint setelah login: wajib kirim header api_key + auth_key
    Route::middleware('verify.auth.key')->group(function (): void {
        // Hapus token sesi dari tabel api_tokens
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Baca & simpan data profil perusahaan pada tabel companies
        Route::get('/profile', [CompanyProfileController::class, 'show'])->name('profile.show');
        Route::post('/profile', [CompanyProfileController::class, 'store'])->name('profile.store');

        // Ambil daftar master faktor emisi dari tabel emission_factors
        Route::get('/factors', [EmissionFactorController::class, 'index'])->name('factors.index');

        // Hitung estimasi emisi & simpan laporan periode ke tabel emission_reports + emission_entries
        Route::post('/emissions/calculate', [EmissionController::class, 'calculate'])->name('emissions.calculate');
        Route::post('/emissions/save', [EmissionController::class, 'save'])->name('emissions.save');

        // Ambil data ringkasan dasbor & riwayat laporan dari tabel emission_reports
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/history', [DashboardController::class, 'history'])->name('history');

        // Ambil daftar rekomendasi pengurangan emisi dari tabel recommendations
        Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
    });
});
