<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyTargetRequest extends FormRequest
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
            'baseline_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'target_year' => ['required', 'integer', 'gt:baseline_year', 'max:2100'],
            'baseline_co2e' => ['required', 'numeric', 'gt:0'],
            'target_reduction_percent' => ['required', 'numeric', 'min:1', 'max:100'],
        ];
    }
}
