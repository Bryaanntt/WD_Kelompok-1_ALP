<?php

namespace App\Models;

use App\Enums\EnvironmentalDocument;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'company_name',
    'industry_sector',
    'nib',
    'environmental_doc',
    'province',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function emissionReports(): HasMany
    {
        return $this->hasMany(EmissionReport::class);
    }

    public function emissionEntries(): HasMany
    {
        return $this->hasMany(EmissionEntry::class);
    }

    public function companyRecommendations(): HasMany
    {
        return $this->hasMany(CompanyRecommendation::class);
    }

    public function targets(): HasMany
    {
        return $this->hasMany(CompanyTarget::class);
    }

    /**
     * Resolve the regional PLN electricity grid name from the province name.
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
