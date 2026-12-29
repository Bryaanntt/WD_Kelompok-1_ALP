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
