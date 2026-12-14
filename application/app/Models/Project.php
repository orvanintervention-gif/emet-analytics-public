<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['lead_id', 'name', 'slug', 'category', 'description', 'difficulty', 'features', 'demonstrates', 'status', 'publication_allowed', 'is_published', 'sort_order'])]
class Project extends Model
{
    protected function casts(): array
    {
        return [
            'features' => 'array', 'demonstrates' => 'array', 'publication_allowed' => 'boolean', 'is_published' => 'boolean',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
