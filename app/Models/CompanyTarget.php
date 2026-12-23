<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'company_id',
    'baseline_year',
    'target_year',
    'baseline_co2e',
    'target_reduction_percent',
    'target_co2e',
])]
class CompanyTarget extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'baseline_year' => 'integer',
            'target_year' => 'integer',
            'baseline_co2e' => 'decimal:4',
            'target_reduction_percent' => 'decimal:2',
            'target_co2e' => 'decimal:4',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
