<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['lead_id', 'request_type', 'solution_type', 'description', 'assistant_transcript', 'problem', 'users_context', 'workflow', 'tools', 'requested_features', 'timing', 'budget', 'preference', 'estimate_min', 'estimate_max', 'complexity', 'human_review_required', 'status'])]
class ProjectRequest extends Model
{
    protected function casts(): array
    {
        return [
            'tools' => 'array',
            'requested_features' => 'array',
            'human_review_required' => 'boolean',
            'estimate_min' => 'decimal:2',
            'estimate_max' => 'decimal:2',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }
}
