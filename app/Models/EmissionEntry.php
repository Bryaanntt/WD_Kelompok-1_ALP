<?php

namespace App\Models;

use App\Enums\DataQuality;
use App\Enums\EmissionScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'emission_report_id',
    'company_id',
    'category_id',
    'factor_id',
    'scope',
    'title',
    'data_quality',
    'quantity',
    'unit',
    'emission_factor_used',
    'factor_source',
    'co2e_ton',
    'period_start',
    'period_end',
    'is_not_applicable',
    'metadata',
])]
class EmissionEntry extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scope' => EmissionScope::class,
            'data_quality' => DataQuality::class,
            'quantity' => 'decimal:4',
            'emission_factor_used' => 'decimal:8',
            'co2e_ton' => 'decimal:4',
            'period_start' => 'date',
            'period_end' => 'date',
            'is_not_applicable' => 'boolean',
            'metadata' => 'array',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(EmissionReport::class, 'emission_report_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EmissionCategory::class, 'category_id');
    }

    public function factor(): BelongsTo
    {
        return $this->belongsTo(EmissionFactor::class, 'factor_id');
    }
}
