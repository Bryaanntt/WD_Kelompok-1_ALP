<?php

namespace App\Models;

use App\Enums\EmissionScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id',
    'scope',
    'sub_category',
    'name',
    'region',
    'unit',
    'factor_tco2e',
    'source',
    'version',
    'is_active',
])]
class EmissionFactor extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scope' => EmissionScope::class,
            'factor_tco2e' => 'decimal:8',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EmissionCategory::class, 'category_id');
    }

    public function entries(): HasMany
    {
        return $this->hasMany(EmissionEntry::class, 'factor_id');
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function forScope(Builder $query, int|EmissionScope $scope): Builder
    {
        $scopeValue = $scope instanceof EmissionScope ? $scope->value : $scope;

        return $query->where('scope', $scopeValue);
    }
}
