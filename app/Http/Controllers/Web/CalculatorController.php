<?php

namespace App\Http\Controllers\Web;

use App\Enums\DataQuality;
use App\Enums\EmissionScope;
use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmissionEntryRequest;
use App\Models\EmissionCategory;
use App\Models\EmissionEntry;
use App\Models\EmissionFactor;
use App\Models\EmissionReport;
use App\Services\EmissionCalculatorService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function __construct(
        private readonly EmissionCalculatorService $calculator,
    ) {}

    /**
     * Redirect default `/kalkulator` ke Scope 1 Langkah 1 (`kendaraan-operasional`).
     */
    public function index(Request $request): RedirectResponse
    {
        $firstCategory = EmissionCategory::query()
            ->forScope(EmissionScope::Scope1)
            ->firstOrFail();

        $period = (string) $request->query('period', now()->format('Y-m'));

        return redirect()->route('calculator.category', [
            'scope' => $firstCategory->scope->value,
            'category' => $firstCategory->slug,
            'period' => $period,
        ]);
    }

    /**
     * Menampilkan halaman form kalkulator & daftar entri tercatat per kategori (Langkah 1/5 s/d 5/5).
     */
    public function showCategory(Request $request, int $scope, EmissionCategory $category): View|JsonResponse
    {
        abort_if($category->scope->value !== $scope, 404);

        $periodCode = (string) $request->query('period', now()->format('Y-m'));
        $scopeCategories = EmissionCategory::query()
            ->forScope($scope)
            ->get();

        if (! auth()->check()) {
            $previewDate = preg_match('/^\d{4}-\d{2}$/', $periodCode) === 1 ? $periodCode . '-01' : $periodCode . '-02-01';
            $previewEndDate = \Carbon\CarbonImmutable::parse($previewDate)->endOfMonth()->toDateString();
            $previewEntries = $category->slug === 'kendaraan-operasional'
                ? collect([
                    (object) [
                        'id' => 0,
                        'title' => 'Avanza Operasional',
                        'factor' => (object) ['name' => 'Bensin (Pertamax)'],
                        'quantity' => 1200,
                        'unit' => 'Liter',
                        'period_start' => $previewDate,
                        'period_end' => $previewEndDate,
                        'co2e_ton' => 2.77,
                    ],
                ])
                : collect();

            $data = [
                'company' => null,
                'period_code' => $periodCode,
                'report' => null,
                'active_scope' => $scope,
                'active_category' => $category,
                'scope_categories' => $scopeCategories,
                'factors' => collect(),
                'active_grid_factor' => null,
                'entries' => $previewEntries,
                'category_total_co2e' => round((float) $previewEntries->sum('co2e_ton'), 2),
            ];

            if (view()->exists('calculator.index')) {
                return view('calculator.index', $data);
            }

            return response()->json([
                'view' => 'calculator.index',
                'data' => $data,
            ]);
        }

        $company = $this->resolveCompany($request);

        $report = EmissionReport::query()
            ->where('company_id', $company->id)
            ->where('period_code', $periodCode)
            ->first();

        $gridRegion = $company->effectiveGridRegion();
        $isElectricity = $this->calculator->isElectricityCategory($category->slug);

        $factors = $isElectricity
            ? EmissionFactor::query()
                ->active()
                ->where('scope', EmissionScope::Scope2->value)
                ->where('region', $gridRegion)
                ->get()
            : EmissionFactor::query()
                ->active()
                ->where('category_id', $category->id)
                ->where(function (Builder $query) use ($gridRegion): void {
                    $query->whereNull('region')->orWhere('region', $gridRegion);
                })
                ->orderBy('id')
                ->get();

        $entries = $report !== null
            ? $report->entries()
                ->where('category_id', $category->id)
                ->with('factor')
                ->latest()
                ->get()
            : collect();

        $data = [
            'company' => $company,
            'period_code' => $periodCode,
            'report' => $report,
            'active_scope' => $scope,
            'active_category' => $category,
            'scope_categories' => $scopeCategories,
            'factors' => $factors,
            'active_grid_factor' => $this->calculator->resolveGridFactorForCompany($company),
            'entries' => $entries,
            'category_total_co2e' => round((float) $entries->sum('co2e_ton'), 2),
        ];

        if (view()->exists('calculator.index')) {
            return view('calculator.index', $data);
        }

        return response()->json([
            'view' => 'calculator.index',
            'data' => $data,
        ]);
    }

    /**
     * Menambahkan 1 item ke modal "Daftar Tercatat" lalu menghitung ulang total laporan di server.
     */
    public function storeEntry(StoreEmissionEntryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $company = $this->resolveCompany($request);

        /** @var EmissionCategory $category */
        $category = EmissionCategory::query()->findOrFail($validated['category_id']);
        $factor = ! empty($validated['factor_id'])
            ? EmissionFactor::query()->find($validated['factor_id'])
            : null;

        $dates = $this->calculator->resolvePeriodDates($validated['period_code']);

        $report = EmissionReport::firstOrCreate(
            [
                'company_id' => $company->id,
                'period_code' => $validated['period_code'],
            ],
            [
                'period_start' => $dates['start']->toDateString(),
                'period_end' => $dates['end']->toDateString(),
                'status' => ReportStatus::Draft,
            ]
        );

        if ($report->isFinal()) {
            return back()->withErrors([
                'period_code' => 'Periode laporan ini sudah final dan tidak dapat diubah lagi.',
            ]);
        }

        $calculated = $this->calculator->calculateEntry($category, $factor, $validated, $company);

        EmissionEntry::create([
            'emission_report_id' => $report->id,
            'company_id' => $company->id,
            'category_id' => $category->id,
            'factor_id' => $factor?->id,
            'scope' => $category->scope->value,
            'title' => $validated['title'],
            'data_quality' => $validated['data_quality'] ?? DataQuality::Measured->value,
            'quantity' => $calculated['quantity'],
            'unit' => $calculated['unit'],
            'emission_factor_used' => $calculated['emission_factor_used'],
            'factor_source' => $calculated['factor_source'],
            'co2e_ton' => $calculated['co2e_ton'],
            'period_start' => $validated['period_start'] ?? $dates['start']->toDateString(),
            'period_end' => $validated['period_end'] ?? $dates['end']->toDateString(),
            'is_not_applicable' => (bool) ($validated['is_not_applicable'] ?? false),
            'metadata' => $validated['metadata'] ?? null,
        ]);

        $this->calculator->recalculateReport($report);

        return redirect()
            ->route('calculator.category', [
                'scope' => $category->scope->value,
                'category' => $category->slug,
                'period' => $report->period_code,
            ])
            ->with('status', 'Data emisi berhasil ditambahkan.');
    }

    /**
     * Mengedit 1 item dari modal "Daftar Tercatat".
     */
    public function updateEntry(StoreEmissionEntryRequest $request, EmissionEntry $entry): RedirectResponse
    {
        $company = $this->resolveCompany($request);
        abort_if($entry->company_id !== $company->id, 403);

        $report = $entry->report;
        if ($report->isFinal()) {
            return back()->withErrors([
                'period_code' => 'Periode laporan ini sudah final dan tidak dapat diubah lagi.',
            ]);
        }

        $validated = $request->validated();
        /** @var EmissionCategory $category */
        $category = EmissionCategory::query()->findOrFail($validated['category_id']);
        $factor = ! empty($validated['factor_id'])
            ? EmissionFactor::query()->find($validated['factor_id'])
            : null;

        $calculated = $this->calculator->calculateEntry($category, $factor, $validated, $company);

        $entry->update([
            'category_id' => $category->id,
            'factor_id' => $factor?->id,
            'scope' => $category->scope->value,
            'title' => $validated['title'],
            'data_quality' => $validated['data_quality'] ?? $entry->data_quality->value,
            'quantity' => $calculated['quantity'],
            'unit' => $calculated['unit'],
            'emission_factor_used' => $calculated['emission_factor_used'],
            'factor_source' => $calculated['factor_source'],
            'co2e_ton' => $calculated['co2e_ton'],
            'period_start' => $validated['period_start'] ?? $entry->period_start?->toDateString(),
            'period_end' => $validated['period_end'] ?? $entry->period_end?->toDateString(),
            'is_not_applicable' => (bool) ($validated['is_not_applicable'] ?? false),
            'metadata' => $validated['metadata'] ?? $entry->metadata,
        ]);

        $this->calculator->recalculateReport($report);

        return redirect()
            ->route('calculator.category', [
                'scope' => $category->scope->value,
                'category' => $category->slug,
                'period' => $report->period_code,
            ])
            ->with('status', 'Data emisi berhasil diperbarui.');
    }

    /**
     * Menghapus 1 item dari modal "Daftar Tercatat".
     */
    public function destroyEntry(Request $request, EmissionEntry $entry): RedirectResponse
    {
        $company = $this->resolveCompany($request);
        abort_if($entry->company_id !== $company->id, 403);

        $report = $entry->report;
        if ($report->isFinal()) {
            return back()->withErrors([
                'period_code' => 'Periode laporan ini sudah final dan tidak dapat dihapus.',
            ]);
        }

        $category = $entry->category;
        $entry->delete();

        $this->calculator->recalculateReport($report);

        return redirect()
            ->route('calculator.category', [
                'scope' => $category->scope->value,
                'category' => $category->slug,
                'period' => $report->period_code,
            ])
            ->with('status', 'Data emisi berhasil dihapus.');
    }

    /**
     * Mengunci laporan periode menjadi `final` ("Selesai & Lihat Ringkasan").
     */
    public function finalizeReport(Request $request, EmissionReport $report): RedirectResponse
    {
        $company = $this->resolveCompany($request);
        abort_if($report->company_id !== $company->id, 403);

        $this->calculator->recalculateReport($report);
        $report->update(['status' => ReportStatus::Final]);

        return redirect()
            ->route('dashboard', ['period' => $report->period_code])
            ->with('status', "Laporan emisi periode {$report->period_code} berhasil difinalisasi.");
    }
}
