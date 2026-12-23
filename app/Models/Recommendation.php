<?php

namespace App\Models;

use App\Enums\EmissionScope;
use App\Enums\RecommendationPriority;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'scope',
    'category_id',
    'priority',
    'title',
    'description',
    'default_reduction_percent',
    'is_active',
])]
class Recommendation extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scope' => EmissionScope::class,
            'priority' => RecommendationPriority::class,
            'default_reduction_percent' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EmissionCategory::class, 'category_id');
    }

    public function companyRecommendations(): HasMany
    {
        return $this->hasMany(CompanyRecommendation::class);
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
