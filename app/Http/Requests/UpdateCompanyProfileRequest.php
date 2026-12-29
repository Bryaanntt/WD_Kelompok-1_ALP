<?php

namespace App\Http\Requests;

use App\Enums\EnvironmentalDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'industry_sector' => ['required', 'string', Rule::in((array) config('cmetric.industry_sectors', []))],
            'nib' => ['required', 'digits:13'],
            'environmental_doc' => ['required', Rule::enum(EnvironmentalDocument::class)],
            'province' => ['required', 'string', 'max:120'],
            'industrial_area' => ['nullable', 'string', 'max:255'],
            'active_facilities' => ['nullable', 'integer', 'min:1'],
            'annual_capacity_ton' => ['nullable', 'numeric', 'min:0'],
            'employee_count' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
