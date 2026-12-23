<?php

namespace App\Services;

use App\Enums\RecommendationStatus;
use App\Models\Company;
use App\Models\CompanyRecommendation;
use App\Models\EmissionReport;
use App\Models\Recommendation;
use Illuminate\Support\Collection;

class RecommendationEngineService
{
    /**
     * Return recommendations tailored to the company's latest emissions along with
     * filter tab counters matching the C-Metric UI (`Semua`, `Scope 1`, `Scope 2`, `Scope 3`, `Masuk Rencana`).
     *
     * @return array{
     *     counts: array{all: int, scope1: int, scope2: int, scope3: int, planned: int},
     *     recommendations: array<int, array<string, mixed>>
     * }
     */
    public function getRecommendationsPayload(Company $company, ?string $filter = null): array
    {
        $allItems = $this->buildEnrichedRecommendations($company);

        $counts = [
            'all' => $allItems->count(),
            'scope1' => $allItems->where('scope', 1)->count(),
            'scope2' => $allItems->where('scope', 2)->count(),
            'scope3' => $allItems->where('scope', 3)->count(),
            'planned' => $allItems->where('is_in_plan', true)->count(),
        ];

        $filtered = $allItems;

        if ($filter !== null && $filter !== '' && $filter !== 'all') {
            if (in_array($filter, ['1', '2', '3'], true)) {
                $scopeFilter = (int) $filter;
                $filtered = $allItems->filter(fn (array $item): bool => $item['scope'] === $scopeFilter);
            } elseif ($filter === 'planned') {
                $filtered = $allItems->filter(fn (array $item): bool => $item['is_in_plan'] === true);
            }
        }

        return [
            'counts' => $counts,
            'recommendations' => $filtered
                ->sortByDesc('estimated_reduction_tco2e')
                ->values()
                ->all(),
        ];
    }

    /**
     * Apply or update a recommendation inside the company's reduction action plan.
     */
    public function applyRecommendation(
        Company $company,
        Recommendation $recommendation,
        ?RecommendationStatus $status = null,
        ?string $notes = null,
    ): CompanyRecommendation {
        $latestReport = $company->emissionReports()
            ->with('entries')
            ->orderByDesc('period_start')
            ->orderByDesc('id')
            ->first();

        $baseEmission = 0.0;
        if ($latestReport instanceof EmissionReport) {
            if ($recommendation->category_id !== null) {
                $baseEmission = (float) $latestReport->entries
                    ->where('category_id', $recommendation->category_id)
                    ->sum('co2e_ton');
            }

            if ($baseEmission <= 0) {
                $baseEmission = match ($recommendation->scope->value) {
                    1 => (float) $latestReport->scope1_total,
                    2 => (float) $latestReport->scope2_total,
                    3 => (float) $latestReport->scope3_total,
                    default => 0.0,
                };
            }
        }

        $estimatedReduction = round($baseEmission * ((float) $recommendation->default_reduction_percent / 100), 2);

        return CompanyRecommendation::updateOrCreate(
            [
                'company_id' => $company->id,
                'recommendation_id' => $recommendation->id,
            ],
            [
                'status' => $status ?? RecommendationStatus::InProgress,
                'estimated_reduction_tco2e' => $estimatedReduction,
                'notes' => $notes,
                'applied_at' => now(),
            ]
        );
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function buildEnrichedRecommendations(Company $company): Collection
    {
        $latestReport = $company->emissionReports()
            ->with('entries')
            ->orderByDesc('period_start')
            ->orderByDesc('id')
            ->first();

        $categoryTotals = $latestReport instanceof EmissionReport
            ? $latestReport->entries->groupBy('category_id')->map(fn (Collection $group): float => (float) $group->sum('co2e_ton'))
            : collect();

        $scopeTotals = [
            1 => (float) ($latestReport?->scope1_total ?? 0),
            2 => (float) ($latestReport?->scope2_total ?? 0),
            3 => (float) ($latestReport?->scope3_total ?? 0),
        ];

        $appliedMap = $company->companyRecommendations()
            ->get()
            ->keyBy('recommendation_id');

        return Recommendation::query()
            ->with('category')
            ->active()
            ->get()
            ->map(function (Recommendation $recommendation) use ($categoryTotals, $scopeTotals, $appliedMap): array {
                /** @var CompanyRecommendation|null $applied */
                $applied = $appliedMap->get($recommendation->id);

                $baseEmission = ($recommendation->category_id !== null && $categoryTotals->has($recommendation->category_id))
                    ? (float) $categoryTotals->get($recommendation->category_id)
                    : ($scopeTotals[$recommendation->scope->value] ?? 0.0);

                $computedReduction = round($baseEmission * ((float) $recommendation->default_reduction_percent / 100), 2);
                $estimatedReduction = $applied !== null && (float) $applied->estimated_reduction_tco2e > 0
                    ? (float) $applied->estimated_reduction_tco2e
                    : $computedReduction;

                $status = $applied?->status ?? RecommendationStatus::Recommended;

                return [
                    'id' => $recommendation->id,
                    'scope' => $recommendation->scope->value,
                    'scope_label' => $recommendation->scope->shortLabel(),
                    'category_id' => $recommendation->category_id,
                    'category_name' => $recommendation->category?->name,
                    'priority' => $recommendation->priority->value,
                    'priority_label' => $recommendation->priority->label(),
                    'title' => $recommendation->title,
                    'description' => $recommendation->description,
                    'status' => $status->value,
                    'status_label' => $status->label(),
                    'is_in_plan' => $applied !== null && in_array($status, [
                        RecommendationStatus::InProgress,
                        RecommendationStatus::InEvaluation,
                        RecommendationStatus::Completed,
                    ], true),
                    'estimated_reduction_tco2e' => $estimatedReduction,
                    'default_reduction_percent' => (float) $recommendation->default_reduction_percent,
                    'notes' => $applied?->notes,
                    'applied_at' => $applied?->applied_at?->toIso8601String(),
                ];
            });
    }
}
