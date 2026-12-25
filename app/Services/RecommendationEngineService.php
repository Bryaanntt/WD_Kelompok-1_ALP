<?php

namespace App\Services;

use App\Models\Company;
use App\Models\EmissionReport;
use App\Models\Recommendation;
use Illuminate\Support\Collection;

class RecommendationEngineService
{
    /**
     * Mengembalikan daftar rekomendasi pengurangan emisi berdasarkan data emisi terbaru perusahaan
     * beserta jumlah counter tab filter (`Semua`, `Scope 1`, `Scope 2`, `Scope 3`).
     *
     * @return array{
     *     counts: array{all: int, scope1: int, scope2: int, scope3: int},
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
        ];

        $filtered = $allItems;

        if ($filter !== null && in_array($filter, ['1', '2', '3'], true)) {
            $scopeFilter = (int) $filter;
            $filtered = $allItems->filter(fn (array $item): bool => $item['scope'] === $scopeFilter);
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

        return Recommendation::query()
            ->with('category')
            ->active()
            ->get()
            ->map(function (Recommendation $recommendation) use ($categoryTotals, $scopeTotals): array {
                $baseEmission = ($recommendation->category_id !== null && $categoryTotals->has($recommendation->category_id))
                    ? (float) $categoryTotals->get($recommendation->category_id)
                    : ($scopeTotals[$recommendation->scope->value] ?? 0.0);

                $estimatedReduction = round($baseEmission * ((float) $recommendation->default_reduction_percent / 100), 2);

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
                    'estimated_reduction_tco2e' => $estimatedReduction,
                    'default_reduction_percent' => (float) $recommendation->default_reduction_percent,
                ];
            });
    }
}
