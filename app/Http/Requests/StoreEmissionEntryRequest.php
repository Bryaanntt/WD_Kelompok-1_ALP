<?php

namespace App\Http\Requests;

use App\Enums\DataQuality;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmissionEntryRequest extends FormRequest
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
            'period_code' => ['required', 'string', 'max:30'],
            'category_id' => ['required', 'integer', 'exists:emission_categories,id'],
            'factor_id' => ['nullable', 'integer', 'exists:emission_factors,id'],
            'title' => ['required', 'string', 'max:255'],
            'data_quality' => ['nullable', Rule::enum(DataQuality::class)],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:50'],
            'custom_factor' => ['nullable', 'numeric', 'min:0'],
            'factor_source' => ['nullable', 'string', 'max:255'],
            'manual_co2e_ton' => ['nullable', 'numeric', 'min:0'],
            'period_start' => ['nullable', 'date'],
            'period_end' => ['nullable', 'date', 'after_or_equal:period_start'],
            'is_not_applicable' => ['nullable', 'boolean'],

            // Parameter khusus kategori (Kendaraan, Logistik, Perjalanan Dinas, Komuter)
            'distance_km' => ['nullable', 'numeric', 'min:0'],
            'fuel_efficiency_km_per_liter' => ['nullable', 'numeric', 'gt:0'],
            'weight_ton' => ['nullable', 'numeric', 'min:0'],
            'trip_count' => ['nullable', 'numeric', 'min:0'],
            'avg_distance_km' => ['nullable', 'numeric', 'min:0'],
            'people_count' => ['nullable', 'numeric', 'min:1'],
            'employee_count' => ['nullable', 'numeric', 'min:0'],
            'one_way_distance_km' => ['nullable', 'numeric', 'min:0'],
            'work_days_per_year' => ['nullable', 'numeric', 'min:0', 'max:366'],
            'wfh_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],

            'metadata' => ['nullable', 'array'],
        ];
    }
}
