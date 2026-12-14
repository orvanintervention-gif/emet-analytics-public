<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name', 'category', 'short_description', 'problem', 'features', 'tools', 'customization', 'estimate_min', 'estimate_max', 'delivery_hint', 'protocol', 'exclusions', 'is_active', 'sort_order'])]
class Solution extends Model
{
    protected function casts(): array
    {
        return [
            'features' => 'array', 'tools' => 'array', 'protocol' => 'array', 'exclusions' => 'array',
            'estimate_min' => 'decimal:2', 'estimate_max' => 'decimal:2', 'is_active' => 'boolean',
        ];
    }

    public function options(): HasMany
    {
        return $this->hasMany(SolutionOption::class)->orderBy('sort_order');
    }
}
