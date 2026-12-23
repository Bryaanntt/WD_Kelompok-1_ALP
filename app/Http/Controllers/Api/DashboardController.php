<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\DashboardAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardAnalyticsService $analytics,
    ) {}

    /**
     * 8. GET /api/dashboard?period=2026
     * Ringkasan total Scope 1/2/3, tren bulanan, sumber emisi terbesar, dan riwayat input.
     */
    public function index(Request $request): JsonResponse
    {
        $company = $this->resolveCompany($request);
        $period = $request->query('period');

        return response()->json(
            $this->analytics->getSummaryForCompany($company, is_string($period) ? $period : null),
            200
        );
    }

    /**
     * 9. GET /api/history
     * Daftar riwayat seluruh periode pelaporan milik perusahaan.
     */
    public function history(Request $request): JsonResponse
    {
        $company = $this->resolveCompany($request);

        return response()->json([
            'history' => $this->analytics->getHistoryForCompany($company),
        ], 200);
    }

    private function resolveCompany(Request $request): Company
    {
        /** @var User $user */
        $user = $request->user();

        return $user->company ?? Company::create([
            'user_id' => $user->id,
            'profile_completed' => false,
        ]);
    }
}
