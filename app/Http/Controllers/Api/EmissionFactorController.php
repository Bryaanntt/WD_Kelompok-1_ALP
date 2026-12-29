<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmissionFactor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Controller API untuk mengambil data master faktor emisi dari tabel emission_factors
class EmissionFactorController extends Controller
{
    // GET /api/factors - baca daftar faktor emisi sesuai scope dan wilayah grid listrik perusahaan
    public function index(Request $request): JsonResponse
    {
        // Tentukan wilayah Grid PLN dari profil perusahaan supaya faktor listrik Scope 2 yang dikirim akurat
        $gridRegion = $this->resolveCompany($request)->effectiveGridRegion();
        $scopeParam = (string) $request->query('scope', 'all');

        $query = EmissionFactor::query()
            ->active()
            ->where(function (Builder $builder) use ($gridRegion): void {
                $builder->whereNull('region')
                    ->orWhere('region', $gridRegion);
            })
            ->orderBy('scope')
            ->orderBy('id');

        if (in_array($scopeParam, ['1', '2', '3'], true)) {
            $query->forScope((int) $scopeParam);
        }

        $factors = $query->get()->map(static fn (EmissionFactor $factor): array => [
            'factor_id' => $factor->id,
            'scope' => $factor->scope->value,
            'category' => $factor->sub_category,
            'name' => $factor->name,
            'unit' => $factor->unit,
            'factor' => (float) $factor->factor_tco2e,
        ])->values()->all();

        return response()->json([
            'factors' => $factors,
            'version' => (string) config('cmetric.factors_version', '1'),
        ], 200);
    }
}
