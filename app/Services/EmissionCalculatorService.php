<?php

namespace App\Services;

use App\Enums\EmissionScope;
use App\Models\Company;
use App\Models\EmissionCategory;
use App\Models\EmissionFactor;
use App\Models\EmissionReport;
use Carbon\CarbonImmutable;
use InvalidArgumentException;

class EmissionCalculatorService
{
    /**
     * Menghitung emisi untuk satu baris entri dari seluruh 15 kategori C-Metric.
     *
     * @param  array<string, mixed>  $payload
     * @return array{quantity: float, unit: string, emission_factor_used: float, factor_source: string|null, co2e_ton: float}
     */
    public function calculateEntry(
        EmissionCategory $category,
        ?EmissionFactor $factor,
        array $payload,
        ?Company $company = null,
    ): array {
        if (! empty($payload['is_not_applicable'])) {
            return [
                'quantity' => 0.0,
                'unit' => (string) ($payload['unit'] ?? $factor?->unit ?? 'unit'),
                'emission_factor_used' => 0.0,
                'factor_source' => $factor?->source,
                'co2e_ton' => 0.0,
            ];
        }

        // Scope 1 Proses Industri: mendukung opsi "Saya sudah punya hasil perhitungan sendiri"
        if (isset($payload['manual_co2e_ton']) && is_numeric($payload['manual_co2e_ton'])) {
            return [
                'quantity' => round((float) ($payload['quantity'] ?? 0), 4),
                'unit' => (string) ($payload['unit'] ?? $factor?->unit ?? 'ton'),
                'emission_factor_used' => (float) ($payload['custom_factor'] ?? $factor?->factor_tco2e ?? 0),
                'factor_source' => (string) ($payload['factor_source'] ?? 'Perhitungan mandiri perusahaan'),
                'co2e_ton' => round((float) $payload['manual_co2e_ton'], 4),
            ];
        }

        // Scope 2 Listrik: otomatis ambil faktor grid PLN sesuai provinsi perusahaan jika belum dipilih
        if ($factor === null && $company !== null && $this->isElectricityCategory($category->slug)) {
            $factor = $this->resolveGridFactorForCompany($company);
        }

        $factorUsed = isset($payload['custom_factor']) && is_numeric($payload['custom_factor'])
            ? (float) $payload['custom_factor']
            : (float) ($factor?->factor_tco2e ?? 0);

        $unit = (string) ($payload['unit'] ?? $factor?->unit ?? 'unit');
        $source = (string) ($payload['factor_source'] ?? $factor?->source ?? '');

        $effectiveQuantity = $this->resolveEffectiveQuantity($category->slug, $payload, $unit);
        $co2eTon = round($effectiveQuantity * $factorUsed, 4);

        return [
            'quantity' => round($effectiveQuantity, 4),
            'unit' => $unit,
            'emission_factor_used' => $factorUsed,
            'factor_source' => $source !== '' ? $source : null,
            'co2e_ton' => $co2eTon,
        ];
    }

    /**
     * Mengambil faktor emisi Grid PLN Scope 2 yang aktif sesuai wilayah provinsi perusahaan.
     */
    public function resolveGridFactorForCompany(Company $company): ?EmissionFactor
    {
        $gridRegion = $company->grid_region ?: Company::resolveGridRegion($company->province);

        return EmissionFactor::query()
            ->active()
            ->where('scope', EmissionScope::Scope2->value)
            ->where('region', $gridRegion)
            ->first()
            ?? EmissionFactor::query()
                ->active()
                ->where('scope', EmissionScope::Scope2->value)
                ->where('region', (string) config('cmetric.default_grid_region', 'Grid Jamali'))
                ->first();
    }

    /**
     * Menghitung sekumpulan entri API sekaligus tanpa menyimpannya ke database (API Spec #6 & #7).
     *
     * @param  array<int, array<string, mixed>>  $entries
     * @return array{
     *     period: string,
     *     scope1: float,
     *     scope2: float,
     *     scope3: float,
     *     total: float,
     *     intensity_per_fte: float|null,
     *     entries: array<int, array{
     *         factor_id: int,
     *         scope: int,
     *         facility: string,
     *         quantity: float,
     *         data_quality: string,
     *         co2e: float,
     *         co2e_exact: float,
     *         factor: EmissionFactor
     *     }>
     * }
     */
    public function calculateApiBatch(Company $company, string $period, array $entries): array
    {
        $factorIds = collect($entries)->pluck('factor_id')->filter()->unique()->values()->all();

        $factors = EmissionFactor::query()
            ->with('category')
            ->active()
            ->whereIn('id', $factorIds)
            ->get()
            ->keyBy('id');

        $scopeTotals = [1 => 0.0, 2 => 0.0, 3 => 0.0];
        $calculatedEntries = [];

        foreach ($entries as $entry) {
            $factorId = (int) ($entry['factor_id'] ?? 0);
            $factor = $factors->get($factorId);

            if ($factor === null) {
                throw new InvalidArgumentException('Invalid factor_id.');
            }

            if (! isset($entry['quantity']) || ! is_numeric($entry['quantity']) || (float) $entry['quantity'] <= 0) {
                throw new InvalidArgumentException('Quantity must be a positive number.');
            }

            $quantity = (float) $entry['quantity'];
            $scope = isset($entry['scope']) && in_array((int) $entry['scope'], [1, 2, 3], true)
                ? (int) $entry['scope']
                : $factor->scope->value;

            $co2eExact = round($quantity * (float) $factor->factor_tco2e, 4);
            $scopeTotals[$scope] += $co2eExact;

            $calculatedEntries[] = [
                'factor_id' => $factor->id,
                'scope' => $scope,
                'facility' => (string) ($entry['facility'] ?? $factor->name),
                'quantity' => $quantity,
                'data_quality' => (string) ($entry['data_quality'] ?? 'measured'),
                'co2e' => round($co2eExact, 2),
                'co2e_exact' => $co2eExact,
                'factor' => $factor,
            ];
        }

        $scope1 = round($scopeTotals[1], 2);
        $scope2 = round($scopeTotals[2], 2);
        $scope3 = round($scopeTotals[3], 2);
        $total = round($scopeTotals[1] + $scopeTotals[2] + $scopeTotals[3], 2);

        $intensityPerFte = ($company->employee_count !== null && $company->employee_count > 0)
            ? round($total / $company->employee_count, 3)
            : null;

        return [
            'period' => $period,
            'scope1' => $scope1,
            'scope2' => $scope2,
            'scope3' => $scope3,
            'total' => $total,
            'intensity_per_fte' => $intensityPerFte,
            'entries' => $calculatedEntries,
        ];
    }

    /**
     * Menghitung ulang dan menyimpan total Scope 1, 2, 3 serta intensitas FTE pada laporan emisi.
     */
    public function recalculateReport(EmissionReport $report): EmissionReport
    {
        $totalsByScope = $report->entries()
            ->selectRaw('scope, COALESCE(SUM(co2e_ton), 0) as total_ton')
            ->groupBy('scope')
            ->pluck('total_ton', 'scope');

        $scope1 = round((float) ($totalsByScope[EmissionScope::Scope1->value] ?? 0), 4);
        $scope2 = round((float) ($totalsByScope[EmissionScope::Scope2->value] ?? 0), 4);
        $scope3 = round((float) ($totalsByScope[EmissionScope::Scope3->value] ?? 0), 4);
        $total = round($scope1 + $scope2 + $scope3, 4);

        $company = $report->company;
        $intensityPerFte = ($company !== null && $company->employee_count !== null && $company->employee_count > 0)
            ? round($total / $company->employee_count, 4)
            : null;

        $report->update([
            'scope1_total' => $scope1,
            'scope2_total' => $scope2,
            'scope3_total' => $scope3,
            'total_co2e' => $total,
            'intensity_per_fte' => $intensityPerFte,
        ]);

        return $report->refresh();
    }

    /**
     * Mengubah kode periode (`2026`, `2026-Q1`, atau `2026-01`) menjadi tanggal mulai dan selesai.
     *
     * @return array{start: CarbonImmutable, end: CarbonImmutable}
     */
    public function resolvePeriodDates(string $periodCode): array
    {
        if (preg_match('/^(\d{4})-Q([1-4])$/', $periodCode, $matches) === 1) {
            $year = (int) $matches[1];
            $quarter = (int) $matches[2];
            $startMonth = (($quarter - 1) * 3) + 1;
            $start = CarbonImmutable::create($year, $startMonth, 1);

            return [
                'start' => $start,
                'end' => $start->addMonths(2)->endOfMonth(),
            ];
        }

        if (preg_match('/^(\d{4})-(\d{2})$/', $periodCode, $matches) === 1) {
            $start = CarbonImmutable::create((int) $matches[1], (int) $matches[2], 1);

            return [
                'start' => $start,
                'end' => $start->endOfMonth(),
            ];
        }

        if (preg_match('/^(\d{4})$/', $periodCode, $matches) === 1) {
            $year = (int) $matches[1];

            return [
                'start' => CarbonImmutable::create($year, 1, 1),
                'end' => CarbonImmutable::create($year, 12, 31),
            ];
        }

        $now = CarbonImmutable::now();

        return [
            'start' => $now->startOfYear(),
            'end' => $now->endOfYear(),
        ];
    }

    private function isElectricityCategory(string $categorySlug): bool
    {
        return in_array($categorySlug, [
            'listrik-kantor',
            'listrik-produksi',
            'listrik-pendingin',
        ], true);
    }

    /**
     * Menentukan jumlah aktivitas efektif berdasarkan rumus khusus tiap kategori.
     *
     * @param  array<string, mixed>  $payload
     */
    private function resolveEffectiveQuantity(string $categorySlug, array $payload, string $unit): float
    {
        return match ($categorySlug) {
            // Kendaraan Operasional: dukung estimasi liter BBM dari jarak tempuh & efisiensi (km/liter)
            'kendaraan-operasional' => (isset($payload['distance_km'], $payload['fuel_efficiency_km_per_liter'])
                && (float) $payload['fuel_efficiency_km_per_liter'] > 0
                && empty($payload['quantity']))
                ? (float) $payload['distance_km'] / (float) $payload['fuel_efficiency_km_per_liter']
                : (float) ($payload['quantity'] ?? 0),

            // Transportasi & Distribusi: ton-km = berat (ton) × jarak (km)
            'transportasi-distribusi' => isset($payload['weight_ton'], $payload['distance_km'])
                ? (float) $payload['weight_ton'] * (float) $payload['distance_km']
                : (float) ($payload['quantity'] ?? 0),

            // Perjalanan Bisnis: pkm = jumlah perjalanan × jarak rata-rata (km) × jumlah orang
            'perjalanan-bisnis' => isset($payload['trip_count'], $payload['avg_distance_km'])
                ? (float) $payload['trip_count']
                    * (float) $payload['avg_distance_km']
                    * (float) ($payload['people_count'] ?? 1)
                : (float) ($payload['quantity'] ?? 0),

            // Perjalanan Karyawan: km = karyawan × (jarak sekali jalan × 2 PP) × hari kerja × (1 - WFH%)
            'perjalanan-karyawan' => isset($payload['employee_count'], $payload['one_way_distance_km'], $payload['work_days_per_year'])
                ? (float) $payload['employee_count']
                    * ((float) $payload['one_way_distance_km'] * 2)
                    * (float) $payload['work_days_per_year']
                    * (1 - ((float) ($payload['wfh_percentage'] ?? 0) / 100))
                : (float) ($payload['quantity'] ?? 0),

            // Barang/Jasa & Limbah: otomatis konversi kg ke ton bila user memilih satuan kg
            'barang-jasa-dibeli', 'limbah-operasional' => strtolower($unit) === 'kg'
                ? ((float) ($payload['quantity'] ?? 0)) / 1000
                : (float) ($payload['quantity'] ?? 0),

            default => (float) ($payload['quantity'] ?? 0),
        };
    }
}
