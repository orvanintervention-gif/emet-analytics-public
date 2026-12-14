<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['solution_id', 'name', 'description', 'estimate_min', 'estimate_max', 'is_active', 'sort_order'])]
class SolutionOption extends Model
{
    protected function casts(): array
    {
        return ['estimate_min' => 'decimal:2', 'estimate_max' => 'decimal:2', 'is_active' => 'boolean'];
    }

    public function solution(): BelongsTo
    {
        return $this->belongsTo(Solution::class);
    }
}
