<?php

namespace App\Http\Controllers\Api;

use App\Enums\EnvironmentalDocument;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Controller API untuk membaca dan menyimpan profil perusahaan di tabel companies
class CompanyProfileController extends Controller
{
    // GET /api/profile - ambil data profil perusahaan milik akun yang sedang login dari tabel companies
    public function show(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $company = $user->company;

        if ($company === null || ! $company->profile_completed) {
            return response()->json(['error' => 'Company profile not found.'], 404);
        }

        return response()->json([
            'company_name' => $company->company_name,
            'industry_sector' => $company->industry_sector,
            'nib' => $company->nib,
            'environmental_doc' => $company->environmental_doc?->value,
            'province' => $company->province,
            'industrial_area' => $company->industrial_area,
            'active_facilities' => $company->active_facilities,
            'annual_capacity_ton' => $company->annual_capacity_ton !== null ? (float) $company->annual_capacity_ton : null,
            'employee_count' => $company->employee_count,
        ], 200);
    }

    // POST /api/profile - simpan atau update data perusahaan ke tabel companies
    public function store(Request $request): JsonResponse
    {
        $companyName = trim((string) $request->input('company_name', ''));
        if ($companyName === '') {
            return response()->json(['error' => 'Please provide company_name.'], 400);
        }

        $nib = trim((string) $request->input('nib', ''));
        if (preg_match('/^\d{13}$/', $nib) !== 1) {
            return response()->json(['error' => 'NIB must be 13 digits.'], 400);
        }

        $environmentalDoc = EnvironmentalDocument::tryFrom(trim((string) $request->input('environmental_doc', '')));
        if ($environmentalDoc === null) {
            return response()->json(['error' => 'Invalid environmental_doc.'], 400);
        }

        $province = $request->filled('province') ? trim((string) $request->input('province')) : null;

        /** @var User $user */
        $user = $request->user();

        // Simpan ke tabel companies dan otomatis isi grid_region dari provinsi untuk faktor listrik Scope 2
        Company::updateOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => $companyName,
                'industry_sector' => trim((string) $request->input('industry_sector', '')),
                'nib' => $nib,
                'environmental_doc' => $environmentalDoc,
                'province' => $province,
                'grid_region' => Company::resolveGridRegion($province),
                'industrial_area' => $request->filled('industrial_area') ? trim((string) $request->input('industrial_area')) : null,
                'active_facilities' => $request->filled('active_facilities') ? (int) $request->input('active_facilities') : null,
                'annual_capacity_ton' => $request->filled('annual_capacity_ton') ? (float) $request->input('annual_capacity_ton') : null,
                'employee_count' => $request->filled('employee_count') ? (int) $request->input('employee_count') : null,
                'profile_completed' => true,
            ]
        );

        return response()->json(['message' => 'Profile saved.'], 200);
    }
}
