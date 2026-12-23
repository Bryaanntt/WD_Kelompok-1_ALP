<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\EmissionCategory;
use App\Models\EmissionFactor;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmissionFactorController extends Controller
{
    /**
     * 5. GET /api/factors?scope=all|1|2|3
     * Mengambil daftar faktor emisi baku; faktor listrik Scope 2 otomatis disesuaikan
     * dengan wilayah grid (`province`) pada profil perusahaan.
     */
    public function index(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $company = $user->company;
        $gridRegion = $company?->grid_region ?: Company::resolveGridRegion($company?->province);

        $scopeParam = (string) $request->query('scope', 'all');

        $query = EmissionFactor::query()
            ->with('category')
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
            'category_slug' => $factor->category?->slug,
            'name' => $factor->name,
            'unit' => $factor->unit,
            'factor' => (float) $factor->factor_tco2e,
            'source' => $factor->source,
        ])->values()->all();

        return response()->json([
            'factors' => $factors,
            'grid_region' => $gridRegion,
            'version' => (string) config('cmetric.factors_version', '1'),
        ], 200);
    }

    /**
     * GET /api/categories
     * Mengembalikan 15 kategori resmi Scope 1, 2, dan 3 beserta catatan anti hitungan ganda.
     */
    public function categories(Request $request): JsonResponse
    {
        $scopeParam = (string) $request->query('scope', 'all');

        $query = EmissionCategory::query()
            ->orderBy('scope')
            ->orderBy('step_order');

        if (in_array($scopeParam, ['1', '2', '3'], true)) {
            $query->forScope((int) $scopeParam);
        }

        $categories = $query->get()->map(static fn (EmissionCategory $category): array => [
            'id' => $category->id,
            'scope' => $category->scope->value,
            'scope_label' => $category->scope->label(),
            'step_order' => $category->step_order,
            'slug' => $category->slug,
            'name' => $category->name,
            'description' => $category->description,
            'double_counting_note' => $category->double_counting_note,
        ])->values()->all();

        return response()->json([
            'categories' => $categories,
        ], 200);
    }
}
