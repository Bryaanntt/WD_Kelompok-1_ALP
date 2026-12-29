<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RecommendationEngineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Controller API untuk mengambil daftar saran pengurangan emisi dari tabel recommendations
class RecommendationController extends Controller
{
    public function __construct(
        private readonly RecommendationEngineService $engine,
    ) {}

    // GET /api/recommendations - ambil daftar rekomendasi sesuai filter scope dan emisi terbaru perusahaan
    public function index(Request $request): JsonResponse
    {
        $company = $this->resolveCompany($request);
        $scope = $request->query('scope');

        return response()->json(
            $this->engine->getRecommendationsPayload($company, is_string($scope) ? $scope : null),
            200
        );
    }
}
