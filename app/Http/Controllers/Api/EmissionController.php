<?php

namespace App\Http\Controllers\Api;

use App\Enums\DataQuality;
use App\Enums\ReportStatus;
use App\Http\Controllers\Controller;
use App\Models\EmissionEntry;
use App\Models\EmissionReport;
use App\Services\EmissionCalculatorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

// Controller API untuk menghitung emisi dan menyimpan laporan periode ke tabel emission_reports & emission_entries
class EmissionController extends Controller
{
    public function __construct(
        private readonly EmissionCalculatorService $calculator,
    ) {}

    // POST /api/emissions/calculate - hitung emisi dari tabel emission_factors tanpa simpan ke database
    public function calculate(Request $request): JsonResponse
    {
        $period = trim((string) $request->input('period', ''));
        if ($period === '') {
            return response()->json(['error' => 'Please specify period.'], 400);
        }

        $entries = $request->input('entries');
        if (! is_array($entries) || count($entries) === 0) {
            return response()->json(['error' => 'Entries must not be empty.'], 400);
        }

        $company = $this->resolveCompany($request);

        try {
            $result = $this->calculator->calculateApiBatch($company, $period, $entries);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['error' => $exception->getMessage()], 400);
        }

        return response()->json([
            'period' => $result['period'],
            'scope1' => $result['scope1'],
            'scope2' => $result['scope2'],
            'scope3' => $result['scope3'],
            'total' => $result['total'],
            'intensity_per_fte' => $result['intensity_per_fte'],
            'entries' => array_map(
                static fn (array $item): array => [
                    'factor_id' => $item['factor_id'],
                    'co2e' => $item['co2e'],
                ],
                $result['entries']
            ),
        ], 200);
    }

    // POST /api/emissions/save - hitung ulang di server lalu simpan ke tabel emission_reports & emission_entries
    public function save(Request $request): JsonResponse
    {
        $period = trim((string) $request->input('period', ''));
        if ($period === '') {
            return response()->json(['error' => 'Please specify period.'], 400);
        }

        $status = ReportStatus::tryFrom(trim((string) $request->input('status', '')));
        if ($status === null) {
            return response()->json(['error' => 'Invalid status.'], 400);
        }

        $entries = $request->input('entries');
        if (! is_array($entries) || count($entries) === 0) {
            return response()->json(['error' => 'Entries must not be empty.'], 400);
        }

        $company = $this->resolveCompany($request);

        // Cek di tabel emission_reports apakah periode ini sudah pernah disimpan
        $existingReport = EmissionReport::query()
            ->where('company_id', $company->id)
            ->where('period_code', $period)
            ->first();

        // Kalau statusnya sudah final, data tidak boleh diubah lagi
        if ($existingReport !== null && $existingReport->isFinal()) {
            return response()->json(['error' => 'Period is already final and cannot be changed.'], 409);
        }

        try {
            $calculated = $this->calculator->calculateApiBatch($company, $period, $entries);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['error' => $exception->getMessage()], 400);
        }

        $dates = $this->calculator->resolvePeriodDates($period);

        // Simpan header laporan ke emission_reports dan rincian aktivitas ke emission_entries dalam satu transaksi
        $report = DB::transaction(function () use ($company, $period, $status, $dates, $calculated, $existingReport): EmissionReport {
            $report = $existingReport ?? EmissionReport::create([
                'company_id' => $company->id,
                'period_code' => $period,
                'period_start' => $dates['start']->toDateString(),
                'period_end' => $dates['end']->toDateString(),
                'status' => $status,
            ]);

            // Jika periode lama masih draft, ganti rincian entri lama dengan data baru
            if ($existingReport !== null) {
                $report->update([
                    'period_start' => $dates['start']->toDateString(),
                    'period_end' => $dates['end']->toDateString(),
                    'status' => $status,
                ]);
                $report->entries()->delete();
            }

            foreach ($calculated['entries'] as $item) {
                $factor = $item['factor'];
                $dataQuality = DataQuality::tryFrom($item['data_quality']) ?? DataQuality::Measured;

                EmissionEntry::create([
                    'emission_report_id' => $report->id,
                    'company_id' => $company->id,
                    'category_id' => $factor->category_id,
                    'factor_id' => $factor->id,
                    'scope' => $item['scope'],
                    'title' => $item['facility'],
                    'data_quality' => $dataQuality,
                    'quantity' => $item['quantity'],
                    'unit' => $factor->unit,
                    'emission_factor_used' => $factor->factor_tco2e,
                    'factor_source' => $factor->source,
                    'co2e_ton' => $item['co2e_exact'],
                    'period_start' => $dates['start']->toDateString(),
                    'period_end' => $dates['end']->toDateString(),
                    'is_not_applicable' => false,
                ]);
            }

            // Hitung ulang total Scope 1, 2, 3 dan intensitas per karyawan pada tabel emission_reports
            return $this->calculator->recalculateReport($report);
        });

        return response()->json([
            'message' => 'Period saved.',
            'period' => $report->period_code,
            'total' => round((float) $report->total_co2e, 2),
        ], 201);
    }
}
