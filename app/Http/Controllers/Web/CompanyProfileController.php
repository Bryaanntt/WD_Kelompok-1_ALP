<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCompanyProfileRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CompanyProfileController extends Controller
{
    public function edit(Request $request): View|JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $company = $user->company ?? Company::create([
            'user_id' => $user->id,
            'profile_completed' => false,
        ]);

        $data = [
            'company' => $company,
            'provinces' => array_keys((array) config('cmetric.province_grid_map', [])),
        ];

        if (view()->exists('profile.edit')) {
            return view('profile.edit', $data);
        }

        return response()->json([
            'view' => 'profile.edit',
            'data' => $data,
        ]);
    }

    public function update(UpdateCompanyProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        /** @var User $user */
        $user = $request->user();

        Company::updateOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => $validated['company_name'],
                'industry_sector' => $validated['industry_sector'],
                'nib' => $validated['nib'],
                'environmental_doc' => $validated['environmental_doc'],
                'province' => $validated['province'],
                'grid_region' => Company::resolveGridRegion($validated['province']),
                'industrial_area' => $validated['industrial_area'] ?? null,
                'active_facilities' => $validated['active_facilities'] ?? null,
                'annual_capacity_ton' => $validated['annual_capacity_ton'] ?? null,
                'employee_count' => $validated['employee_count'] ?? null,
                'profile_completed' => true,
            ]
        );

        return redirect()
            ->route('calculator.index')
            ->with('status', 'Profil perusahaan berhasil disimpan.');
    }
}
