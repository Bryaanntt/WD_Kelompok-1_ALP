<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\RecommendationEngineService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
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
        ];

        if (view()->exists('recommendations.index')) {
            return view('recommendations.index', $data);
        }

        return response()->json([
            'view' => 'recommendations.index',
            'data' => $data,
        ]);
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
