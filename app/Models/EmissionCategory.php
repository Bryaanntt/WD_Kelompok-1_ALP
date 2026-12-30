<?php

namespace App\Models;

use App\Enums\EmissionScope;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'scope',
    'step_order',
    'slug',
    'name',
    'description',
    'double_counting_note',
])]
class EmissionCategory extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scope' => EmissionScope::class,
            'step_order' => 'integer',
        ];
    }

    #[Scope]
    protected function forScope(Builder $query, int|EmissionScope $scope): Builder
    {
        $scopeValue = $scope instanceof EmissionScope ? $scope->value : $scope;

        return $query->where('scope', $scopeValue)->orderBy('step_order');
    }
}
