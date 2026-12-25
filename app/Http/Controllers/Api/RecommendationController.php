<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\RecommendationEngineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function __construct(
        private readonly RecommendationEngineService $engine,
    ) {}

    /**
     * 10. GET /api/recommendations?scope=all|1|2|3
     * Daftar rekomendasi pengurangan emisi berdasarkan kontribusi terbesar perusahaan.
     */
    public function index(Request $request): JsonResponse
    {
        $company = $this->resolveCompany($request);
        $filter = $request->query('scope');

        return response()->json(
            $this->engine->getRecommendationsPayload($company, is_string($filter) ? $filter : null),
            200
        );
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
