<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DashboardAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Controller API untuk mengambil data ringkasan dasbor dan riwayat laporan dari tabel emission_reports
class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardAnalyticsService $analytics,
    ) {}

    // GET /api/dashboard - ambil ringkasan emisi Scope 1/2/3, tren bulanan, dan sumber terbesar
    public function index(Request $request): JsonResponse
    {
        $company = $this->resolveCompany($request);
        $period = $request->query('period');

        return response()->json(
            $this->analytics->getSummaryForCompany($company, is_string($period) ? $period : null),
            200
        );
    }

    // GET /api/history - ambil daftar seluruh riwayat laporan perusahaan di tabel emission_reports
    public function history(Request $request): JsonResponse
    {
        $company = $this->resolveCompany($request);

        return response()->json([
            'history' => $this->analytics->getHistoryForCompany($company),
        ], 200);
    }
}
