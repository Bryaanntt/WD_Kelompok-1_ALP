<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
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

        $filter = $request->query('scope');

        if (! auth()->check()) {
            $activeFilter = is_string($filter) && in_array($filter, ['1', '2', '3'], true) ? $filter : 'all';
            $allRecommendations = collect([
                [
                    'id' => 'preview-1',
                    'scope' => '2',
                    'scope_label' => 'Scope 2',
                    'priority_label' => 'Prioritas tinggi',
                    'category_name' => 'Listrik Produksi',
                    'title' => 'Pemasangan PLTS Atap untuk 30% Beban Listrik Pabrik',
                    'description' => 'Mengalihkan sebagian daya siang hari ke panel surya menurunkan ketergantungan listrik PLN secara signifikan.',
                    'estimated_reduction_tco2e' => 165.00,
                    'default_reduction_percent' => 30,
                ],
                [
                    'id' => 'preview-2',
                    'scope' => '2',
                    'scope_label' => 'Scope 2',
                    'priority_label' => 'Prioritas sedang',
                    'category_name' => 'Listrik Kantor',
                    'title' => 'Audit Pencahayaan LED & Sensor Otomatis HVAC Gudang',
                    'description' => 'Mengganti lampu konvensional dengan LED industri serta memasang pengatur suhu otomatis di area kantor dan penyimpanan.',
                    'estimated_reduction_tco2e' => 42.00,
                    'default_reduction_percent' => 18,
                ],
                [
                    'id' => 'preview-3',
                    'scope' => '1',
                    'scope_label' => 'Scope 1',
                    'priority_label' => 'Prioritas sedang',
                    'category_name' => 'Boiler & Mesin Produksi',
                    'title' => 'Pemeliharaan Berkala Boiler & Efisiensi Pembakaran',
                    'description' => 'Kalibrasi rasio udara-bahan bakar pada boiler produksi setiap kuartal untuk menjaga efisiensi termal dan mengurangi pemborosan solar.',
                    'estimated_reduction_tco2e' => 36.50,
                    'default_reduction_percent' => 15,
                ],
                [
                    'id' => 'preview-4',
                    'scope' => '3',
                    'scope_label' => 'Scope 3',
                    'priority_label' => 'Prioritas rendah',
                    'category_name' => 'Limbah Operasional',
                    'title' => 'Pemilahan Limbah Industri & Kemitraan Daur Ulang',
                    'description' => 'Mengurangi volume limbah padat yang berakhir di TPA melalui program daur ulang kemasan dan material sisa bersama mitra lokal.',
                    'estimated_reduction_tco2e' => 30.00,
                    'default_reduction_percent' => 12,
                ],
            ]);

            $filtered = $activeFilter === 'all'
                ? $allRecommendations
                : $allRecommendations->where('scope', $activeFilter)->values();

            return view('recommendations.index', [
                'company' => null,
                'active_filter' => $activeFilter,
                'counts' => [
                    'all' => $allRecommendations->count(),
                    'scope1' => $allRecommendations->where('scope', '1')->count(),
                    'scope2' => $allRecommendations->where('scope', '2')->count(),
                    'scope3' => $allRecommendations->where('scope', '3')->count(),
                ],
                'recommendations' => $filtered->all(),
            ]);
        }

        $company = $this->resolveCompany($request);
        $filter = $request->query('scope');

        if ($request->user() === null) {
            $activeFilter = is_string($filter) && in_array($filter, ['1', '2', '3'], true) ? $filter : 'all';
            $allRecommendations = collect([
                [
                    'id' => 'preview-1',
                    'scope' => '2',
                    'scope_label' => 'Scope 2',
                    'priority_label' => 'Prioritas tinggi',
                    'category_name' => 'Listrik Produksi',
                    'title' => 'Pemasangan PLTS Atap untuk 30% Beban Listrik Pabrik',
                    'description' => 'Mengalihkan sebagian daya siang hari ke panel surya menurunkan ketergantungan listrik PLN secara signifikan.',
                    'estimated_reduction_tco2e' => 165.00,
                    'default_reduction_percent' => 30,
                ],
                [
                    'id' => 'preview-2',
                    'scope' => '2',
                    'scope_label' => 'Scope 2',
                    'priority_label' => 'Prioritas sedang',
                    'category_name' => 'Listrik Kantor',
                    'title' => 'Audit Pencahayaan LED & Sensor Otomatis HVAC Gudang',
                    'description' => 'Mengganti lampu konvensional dengan LED industri serta memasang pengatur suhu otomatis di area kantor dan penyimpanan.',
                    'estimated_reduction_tco2e' => 42.00,
                    'default_reduction_percent' => 18,
                ],
                [
                    'id' => 'preview-3',
                    'scope' => '1',
                    'scope_label' => 'Scope 1',
                    'priority_label' => 'Prioritas sedang',
                    'category_name' => 'Boiler & Mesin Produksi',
                    'title' => 'Pemeliharaan Berkala Boiler & Efisiensi Pembakaran',
                    'description' => 'Kalibrasi rasio udara-bahan bakar pada boiler produksi setiap kuartal untuk menjaga efisiensi termal dan mengurangi pemborosan solar.',
                    'estimated_reduction_tco2e' => 36.50,
                    'default_reduction_percent' => 15,
                ],
                [
                    'id' => 'preview-4',
                    'scope' => '3',
                    'scope_label' => 'Scope 3',
                    'priority_label' => 'Prioritas rendah',
                    'category_name' => 'Limbah Operasional',
                    'title' => 'Pemilahan Limbah Industri & Kemitraan Daur Ulang',
                    'description' => 'Mengurangi volume limbah padat yang berakhir di TPA melalui program daur ulang kemasan dan material sisa bersama mitra lokal.',
                    'estimated_reduction_tco2e' => 30.00,
                    'default_reduction_percent' => 12,
                ],
            ]);

            $filtered = $activeFilter === 'all'
                ? $allRecommendations
                : $allRecommendations->where('scope', $activeFilter)->values();

            return view('recommendations.index', [
                'company' => null,
                'active_filter' => $activeFilter,
                'counts' => [
                    'all' => 22,
                    'scope1' => 7,
                    'scope2' => 8,
                    'scope3' => 7,
                ],
                'recommendations' => $filtered->all(),
            ]);
        }

        $company = $this->resolveCompany($request);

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
}
