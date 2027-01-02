<?php

namespace App\Models;

use App\Enums\EnvironmentalDocument;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'company_name',
    'industry_sector',
    'nib',
    'environmental_doc',
    'province',
    'company_address',
    'postal_code',
    'grid_region',
    'industrial_area',
    'active_facilities',
    'annual_capacity_ton',
    'employee_count',
    'profile_completed',
])]
class Company extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'environmental_doc' => EnvironmentalDocument::class,
            'active_facilities' => 'integer',
            'annual_capacity_ton' => 'decimal:2',
            'employee_count' => 'integer',
            'profile_completed' => 'boolean',
        ];
    }

    public function emissionReports(): HasMany
    {
        return $this->hasMany(EmissionReport::class);
    }

    /**
     * Mengambil wilayah Grid listrik PLN yang berlaku untuk perusahaan ini.
     */
    public function effectiveGridRegion(): string
    {
        return $this->grid_region ?: self::resolveGridRegion($this->province);
    }

    /**
     * Menentukan nama wilayah Grid listrik PLN berdasarkan nama provinsi perusahaan.
     */
    public static function resolveGridRegion(?string $province): string
    {
        if ($province === null || $province === '') {
            return (string) config('cmetric.default_grid_region', 'Grid Jamali');
        }

        /** @var array<string, string> $map */
        $map = config('cmetric.province_grid_map', []);

        return $map[$province] ?? (string) config('cmetric.default_grid_region', 'Grid Jamali');
    }
}
