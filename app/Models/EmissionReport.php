<?php

namespace App\Models;

use App\Enums\ReportStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'company_id',
    'period_code',
    'period_start',
    'period_end',
    'status',
    'scope1_total',
    'scope2_total',
    'scope3_total',
    'total_co2e',
    'intensity_per_fte',
])]
class EmissionReport extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'status' => ReportStatus::class,
            'scope1_total' => 'decimal:4',
            'scope2_total' => 'decimal:4',
            'scope3_total' => 'decimal:4',
            'total_co2e' => 'decimal:4',
            'intensity_per_fte' => 'decimal:4',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(EmissionEntry::class);
    }

    public function isFinal(): bool
    {
        return $this->status === ReportStatus::Final;
    }
}
