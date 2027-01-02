<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\DashboardAnalyticsService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardAnalyticsService $analytics,
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        if (! auth()->check()) {
            $periodCode = (string) $request->query('period', (string) now()->year);
            $data = [
                'company' => null,
                'period_code' => $periodCode,
                'available_periods' => ['2026', '2025', '2024'],
                'summary' => [
                    'total_co2e' => 92.68,
                    'change_percent' => -14.2,
                    'previous_period_code' => 'November',
                    'dominant_scope' => 2,
                    'scope1' => ['total' => 8.29, 'percent' => 8.9],
                    'scope2' => ['total' => 84.39, 'percent' => 91.1],
                    'scope3' => ['total' => 0.00, 'percent' => 0.0],
                ],
                'monthly_trend' => [
                    ['label' => 'Jan', 'scope1' => 30.0, 'scope2' => 54.0, 'scope3' => 34.0, 'total' => 118.0],
                    ['label' => 'Feb', 'scope1' => 32.0, 'scope2' => 62.0, 'scope3' => 30.0, 'total' => 124.0],
                    ['label' => 'Mar', 'scope1' => 30.0, 'scope2' => 61.0, 'scope3' => 32.0, 'total' => 123.0],
                    ['label' => 'Apr', 'scope1' => 34.0, 'scope2' => 62.0, 'scope3' => 35.0, 'total' => 131.0],
                    ['label' => 'Mei', 'scope1' => 34.0, 'scope2' => 68.0, 'scope3' => 32.0, 'total' => 134.0],
                    ['label' => 'Jun', 'scope1' => 32.0, 'scope2' => 64.0, 'scope3' => 31.0, 'total' => 127.0],
                    ['label' => 'Jul', 'scope1' => 30.0, 'scope2' => 61.0, 'scope3' => 30.0, 'total' => 121.0],
                    ['label' => 'Agu', 'scope1' => 30.0, 'scope2' => 60.0, 'scope3' => 29.0, 'total' => 119.0],
                    ['label' => 'Sep', 'scope1' => 30.0, 'scope2' => 56.0, 'scope3' => 32.0, 'total' => 118.0],
                    ['label' => 'Okt', 'scope1' => 28.0, 'scope2' => 54.0, 'scope3' => 30.0, 'total' => 112.0],
                    ['label' => 'Nov', 'scope1' => 27.0, 'scope2' => 53.0, 'scope3' => 28.0, 'total' => 108.0],
                    ['label' => 'Des', 'scope1' => 8.29, 'scope2' => 84.39, 'scope3' => 0.0, 'total' => 92.68],
                ],
                'top_sources' => [
                    ['category_name' => 'Listrik Pabrik', 'scope' => 2, 'percent' => 48.0],
                    ['category_name' => 'Kendaraan', 'scope' => 1, 'percent' => 18.4],
                    ['category_name' => 'Logistik', 'scope' => 3, 'percent' => 14.2],
                    ['category_name' => 'Boiler & Lainnya', 'scope' => 1, 'percent' => 19.4],
                ],
                'recent_entries' => [
                    [
                        'period' => 'Desember ' . $periodCode,
                        'title' => 'Listrik Pabrik & Armada Operasional',
                        'category_name' => 'Scope 1 & Scope 2',
                        'scope_label' => 'Scope 1, 2',
                        'scope1' => 8.29,
                        'scope2' => 84.39,
                        'scope3' => null,
                        'co2e_ton' => 92.68,
                        'status' => 'draft',
                        'status_label' => 'Sebagian (Scope 1, 2)',
                    ],
                    [
                        'period' => 'November ' . $periodCode,
                        'title' => 'Rekap Operasional Lengkap',
                        'category_name' => 'Scope 1, 2 & 3',
                        'scope_label' => 'Lengkap',
                        'scope1' => 32.40,
                        'scope2' => 55.10,
                        'scope3' => 20.50,
                        'co2e_ton' => 108.00,
                        'status' => 'final',
                        'status_label' => 'Lengkap',
                    ],
                    [
                        'period' => 'Oktober ' . $periodCode,
                        'title' => 'Rekap Operasional Lengkap',
                        'category_name' => 'Scope 1, 2 & 3',
                        'scope_label' => 'Lengkap',
                        'scope1' => 31.80,
                        'scope2' => 58.40,
                        'scope3' => 21.80,
                        'co2e_ton' => 112.00,
                        'status' => 'final',
                        'status_label' => 'Lengkap',
                    ],
                ],
            ];

            return view('dashboard.index', $data);
        }

        $company = $this->resolveCompany($request);
        $period = $request->query('period');

        $data = array_merge(
            ['company' => $company],
            $this->analytics->getSummaryForCompany($company, is_string($period) ? $period : null)
        );

        if (view()->exists('dashboard.index')) {
            return view('dashboard.index', $data);
        }

        return response()->json([
            'view' => 'dashboard.index',
            'data' => $data,
        ]);
    }
}
