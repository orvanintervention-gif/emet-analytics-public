<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['lead_id', 'answers', 'summary', 'complexity', 'estimate_min', 'estimate_max', 'requires_human_validation', 'status'])]
class EstimatorSubmission extends Model
{
    protected function casts(): array
    {
        return ['answers' => 'array', 'estimate_min' => 'decimal:2', 'estimate_max' => 'decimal:2', 'requires_human_validation' => 'boolean'];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
