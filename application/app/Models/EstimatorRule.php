<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'conditions', 'complexity', 'estimate_min', 'estimate_max', 'delivery_hint', 'requires_human_validation', 'is_active', 'priority'])]
class EstimatorRule extends Model
{
    protected function casts(): array
    {
        return [
            'conditions' => 'array', 'estimate_min' => 'decimal:2', 'estimate_max' => 'decimal:2',
            'requires_human_validation' => 'boolean', 'is_active' => 'boolean',
        ];
    }
}
