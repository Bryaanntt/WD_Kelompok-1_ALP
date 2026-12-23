<?php

namespace App\Http\Controllers\Web;

use App\Enums\RecommendationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCompanyTargetRequest;
use App\Models\Company;
use App\Models\CompanyTarget;
use App\Models\Recommendation;
use App\Models\User;
use App\Services\RecommendationEngineService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RecommendationController extends Controller
{
    public function __construct(
        private readonly RecommendationEngineService $engine,
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $company = $this->resolveCompany($request);
        $filter = $request->query('scope');

        $payload = $this->engine->getRecommendationsPayload($company, is_string($filter) ? $filter : null);

        $data = [
            'company' => $company,
            'active_filter' => is_string($filter) ? $filter : 'all',
            'counts' => $payload['counts'],
            'recommendations' => $payload['recommendations'],
            'targets' => $company->targets()->orderBy('target_year')->get(),
        ];

        if (view()->exists('recommendations.index')) {
            return view('recommendations.index', $data);
        }

        return response()->json([
            'view' => 'recommendations.index',
            'data' => $data,
        ]);
    }

    public function apply(Request $request, Recommendation $recommendation): RedirectResponse
    {
        $company = $this->resolveCompany($request);
        $status = RecommendationStatus::tryFrom((string) $request->input('status', RecommendationStatus::InProgress->value))
            ?? RecommendationStatus::InProgress;
        $notes = $request->filled('notes') ? trim((string) $request->input('notes')) : null;

        $this->engine->applyRecommendation($company, $recommendation, $status, $notes);

        return redirect()
            ->route('recommendations.index')
            ->with('status', 'Rencana aksi penurunan emisi berhasil diperbarui.');
    }

    public function updateTarget(UpdateCompanyTargetRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $company = $this->resolveCompany($request);

        $baselineCo2e = (float) $validated['baseline_co2e'];
        $reductionPercent = (float) $validated['target_reduction_percent'];
        $targetCo2e = round($baselineCo2e * (1 - ($reductionPercent / 100)), 4);

        CompanyTarget::updateOrCreate(
            [
                'company_id' => $company->id,
                'target_year' => (int) $validated['target_year'],
            ],
            [
                'baseline_year' => (int) $validated['baseline_year'],
                'baseline_co2e' => $baselineCo2e,
                'target_reduction_percent' => $reductionPercent,
                'target_co2e' => $targetCo2e,
            ]
        );

        return redirect()
            ->route('recommendations.index')
            ->with('status', 'Target penurunan emisi berhasil disimpan.');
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
