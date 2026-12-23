<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyProfileController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EmissionController;
use App\Http\Controllers\Api\EmissionFactorController;
use App\Http\Controllers\Api\RecommendationController;
use Illuminate\Support\Facades\Route;

Route::middleware('verify.api.key')->name('api.')->group(function (): void {
    // Public API endpoints (hanya butuh header `api_key`)
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    // Protected API endpoints (butuh header `api_key` + `auth_key`)
    Route::middleware('verify.auth.key')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // 3 & 4. Profil Perusahaan
        Route::get('/profile', [CompanyProfileController::class, 'show'])->name('profile.show');
        Route::post('/profile', [CompanyProfileController::class, 'store'])->name('profile.store');

        // 5. Faktor Emisi & Master 15 Kategori
        Route::get('/factors', [EmissionFactorController::class, 'index'])->name('factors.index');
        Route::get('/categories', [EmissionFactorController::class, 'categories'])->name('categories.index');

        // 6 & 7. Perhitungan & Simpan Periode Emisi
        Route::post('/emissions/calculate', [EmissionController::class, 'calculate'])->name('emissions.calculate');
        Route::post('/emissions/save', [EmissionController::class, 'save'])->name('emissions.save');

        // 8 & 9. Dasbor & Riwayat Pelaporan
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/history', [DashboardController::class, 'history'])->name('history');

        // 10. Rekomendasi Pengurangan Emisi
        Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
        Route::post('/recommendations/{recommendation}/apply', [RecommendationController::class, 'apply'])->name('recommendations.apply');
    });
});
