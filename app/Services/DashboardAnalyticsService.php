<?php

namespace App\Services;

use App\Enums\EmissionScope;
use App\Models\Company;
use App\Models\EmissionEntry;
use App\Models\EmissionReport;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class DashboardAnalyticsService
{
    /**
     * Menyusun seluruh data ringkasan dan grafik dasbor untuk perusahaan pada periode tertentu.
     *
     * @return array<string, mixed>
     */
    public function getSummaryForCompany(Company $company, ?string $periodCode = null): array
    {
        $reports = $company->emissionReports()
            ->with('entries.category')
            ->orderByDesc('period_start')
            ->orderByDesc('id')
            ->get();

        $availableYears = $reports
            ->map(fn (EmissionReport $report): string => substr((string) $report->period_code, 0, 4))
            ->filter(fn (string $year): bool => preg_match('/^\d{4}$/', $year) === 1)
            ->unique()
            ->sortDesc()
            ->values();

        $requestedYear = $periodCode !== null && preg_match('/^(\d{4})/', $periodCode, $matches) === 1
            ? $matches[1]
            : null;

        $activeYear = $requestedYear !== null && $availableYears->contains($requestedYear)
            ? $requestedYear
            : ($availableYears->first() ?? (string) now()->year);

        $yearReports = $reports->filter(
            fn (EmissionReport $report): bool => str_starts_with((string) $report->period_code, $activeYear)
        );

        $scope1 = (float) $yearReports->sum('scope1_total');
        $scope2 = (float) $yearReports->sum('scope2_total');
        $scope3 = (float) $yearReports->sum('scope3_total');
        $total = (float) $yearReports->sum('total_co2e');

        $previousYear = $availableYears->first(fn (string $year): bool => (int) $year < (int) $activeYear);
        $previousTotal = $previousYear !== null
            ? (float) $reports
                ->filter(fn (EmissionReport $report): bool => str_starts_with((string) $report->period_code, $previousYear))
                ->sum('total_co2e')
            : 0.0;

        $changePercent = $previousTotal > 0
            ? round((($total - $previousTotal) / $previousTotal) * 100, 1)
            : null;

        $entries = $yearReports
            ->flatMap(fn (EmissionReport $report) => $report->entries->each(
                fn (EmissionEntry $entry) => $entry->setRelation('report', $report)
            ))
            ->sortByDesc('co2e_ton')
            ->values();

        $monthlyTrend = $this->buildMonthlyTrend($entries);
        $topSources = $this->buildTopSources($entries, $total);

        $dominantScope = collect([
            1 => $scope1,
            2 => $scope2,
            3 => $scope3,
        ])->sortDesc()->keys()->first();

        $intensityPerFte = $company->employee_count !== null && $company->employee_count > 0
            ? round($total / $company->employee_count, 3)
            : null;

        $allFinal = $yearReports->isNotEmpty() && $yearReports->every(fn (EmissionReport $report): bool => $report->isFinal());

        return [
            'period_code' => $activeYear,
            'report_status' => $yearReports->isEmpty() ? null : ($allFinal ? 'final' : 'draft'),
            'available_periods' => $availableYears->isNotEmpty() ? $availableYears->all() : [$activeYear],
            'summary' => [
                'total_co2e' => round($total, 2),
                'change_percent' => $changePercent,
                'previous_period_code' => $previousYear,
                'intensity_per_fte' => $intensityPerFte,
                'scope1' => [
                    'total' => round($scope1, 2),
                    'percent' => $total > 0 ? round(($scope1 / $total) * 100, 1) : 0.0,
                ],
                'scope2' => [
                    'total' => round($scope2, 2),
                    'percent' => $total > 0 ? round(($scope2 / $total) * 100, 1) : 0.0,
                ],
                'scope3' => [
                    'total' => round($scope3, 2),
                    'percent' => $total > 0 ? round(($scope3 / $total) * 100, 1) : 0.0,
                ],
                'dominant_scope' => $total > 0 ? $dominantScope : null,
            ],
            'monthly_trend' => $monthlyTrend,
            'top_sources' => $topSources,
            'recent_entries' => $entries->map(fn (EmissionEntry $entry): array => [
                'id' => $entry->id,
                'period' => $this->formatPeriodRange($entry->period_start, $entry->period_end, $entry->report?->period_code),
                'title' => $entry->title,
                'category_name' => $entry->category?->name,
                'category_slug' => $entry->category?->slug,
                'scope' => $entry->scope->value,
                'scope_label' => $entry->scope->shortLabel(),
                'co2e_ton' => round((float) $entry->co2e_ton, 2),
                'status' => $entry->report?->status->value ?? 'draft',
                'status_label' => $entry->report?->status->label() ?? 'Draf',
            ])->values()->all(),
        ];
    }

    // Ambil daftar riwayat seluruh laporan periode milik perusahaan dari tabel emission_reports
    /**
     * @return array<int, array<string, mixed>>
     */
    public function getHistoryForCompany(Company $company): array
    {
        return $company->emissionReports()
            ->withCount('entries')
            ->orderByDesc('period_start')
            ->orderByDesc('id')
            ->get()
            ->map(fn (EmissionReport $report): array => [
                'id' => $report->id,
                'period' => $report->period_code,
                'period_start' => $report->period_start?->toDateString(),
                'period_end' => $report->period_end?->toDateString(),
                'status' => $report->status->value,
                'status_label' => $report->status->label(),
                'scope1' => round((float) $report->scope1_total, 2),
                'scope2' => round((float) $report->scope2_total, 2),
                'scope3' => round((float) $report->scope3_total, 2),
                'total' => round((float) $report->total_co2e, 2),
                'intensity_per_fte' => $report->intensity_per_fte !== null
                    ? round((float) $report->intensity_per_fte, 3)
                    : null,
                'entries_count' => $report->entries_count,
                'updated_at' => $report->updated_at?->toIso8601String(),
            ])
            ->values()
            ->all();
    }

    /**
     * Membagi emisi setiap entri secara proporsional ke rentang bulan aktifnya (Jan-Des).
     *
     * @param  Collection<int, EmissionEntry>  $entries
     * @return array<int, array{month: int, label: string, scope1: float, scope2: float, scope3: float, total: float}>
     */
    private function buildMonthlyTrend(Collection $entries): array
    {
        $monthLabels = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $months = [];
        for ($m = 1; $m <= 12; $m++) {
            $months[$m] = [
                'month' => $m,
                'label' => $monthLabels[$m],
                'scope1' => 0.0,
                'scope2' => 0.0,
                'scope3' => 0.0,
                'total' => 0.0,
            ];
        }

        foreach ($entries as $entry) {
            $co2e = (float) $entry->co2e_ton;
            if ($co2e <= 0) {
                continue;
            }

            $startMonth = $entry->period_start?->month ?? 1;
            $endMonth = $entry->period_end?->month ?? 12;

            if ($endMonth < $startMonth) {
                $startMonth = 1;
                $endMonth = 12;
            }

            $span = max(1, ($endMonth - $startMonth) + 1);
            $monthlyShare = $co2e / $span;
            $scopeKey = match ($entry->scope) {
                EmissionScope::Scope1 => 'scope1',
                EmissionScope::Scope2 => 'scope2',
                EmissionScope::Scope3 => 'scope3',
            };

            for ($m = $startMonth; $m <= $endMonth; $m++) {
                $months[$m][$scopeKey] += $monthlyShare;
                $months[$m]['total'] += $monthlyShare;
            }
        }

        return array_values(array_map(static fn (array $row): array => [
            'month' => $row['month'],
            'label' => $row['label'],
            'scope1' => round($row['scope1'], 2),
            'scope2' => round($row['scope2'], 2),
            'scope3' => round($row['scope3'], 2),
            'total' => round($row['total'], 2),
        ], $months));
    }

    /**
     * Mengurutkan kategori sumber emisi berdasarkan kontribusi tCO2e terbesar.
     *
     * @param  Collection<int, EmissionEntry>  $entries
     * @return array<int, array{category_id: int|null, category_name: string, scope: int, co2e_ton: float, percent: float}>
     */
    private function buildTopSources(Collection $entries, float $totalCo2e): array
    {
        return $entries
            ->groupBy('category_id')
            ->map(function (Collection $group) use ($totalCo2e): array {
                /** @var EmissionEntry $first */
                $first = $group->first();
                $sum = (float) $group->sum('co2e_ton');

                return [
                    'category_id' => $first->category_id,
                    'category_name' => $first->category?->name ?? 'Lainnya',
                    'scope' => $first->scope->value,
                    'co2e_ton' => round($sum, 2),
                    'percent' => $totalCo2e > 0 ? round(($sum / $totalCo2e) * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('co2e_ton')
            ->values()
            ->all();
    }

    private function formatPeriodRange(?CarbonInterface $start, ?CarbonInterface $end, ?string $fallback): string
    {
        if ($start !== null && $end !== null) {
            return $start->translatedFormat('M').'–'.$end->translatedFormat('M Y');
        }

        return $fallback ?? '-';
    }
}
