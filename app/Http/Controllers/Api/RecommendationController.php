<?php

namespace App\Http\Controllers\Api;

use App\Enums\RecommendationStatus;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Recommendation;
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
     * 10. GET /api/recommendations?scope=all|1|2|3|planned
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

    /**
     * POST /api/recommendations/{recommendation}/apply
     * Menerapkan atau memperbarui status rencana aksi penurunan emisi perusahaan.
     */
    public function apply(Request $request, Recommendation $recommendation): JsonResponse
    {
        $statusInput = $request->input('status', RecommendationStatus::InProgress->value);
        $status = RecommendationStatus::tryFrom((string) $statusInput);

        if ($status === null) {
            return response()->json([
                'error' => 'Invalid recommendation status.',
            ], 400);
        }

        $company = $this->resolveCompany($request);
        $notes = $request->filled('notes') ? trim((string) $request->input('notes')) : null;

        $applied = $this->engine->applyRecommendation($company, $recommendation, $status, $notes);

        return response()->json([
            'message' => 'Recommendation plan updated.',
            'recommendation_id' => $recommendation->id,
            'status' => $applied->status->value,
            'status_label' => $applied->status->label(),
            'estimated_reduction_tco2e' => (float) $applied->estimated_reduction_tco2e,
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
