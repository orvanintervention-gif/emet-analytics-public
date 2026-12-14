<?php

namespace App\Models;

use App\Support\UtcDateTime;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['lead_id', 'title', 'details', 'status', 'due_at', 'assigned_to'])]
class Task extends Model
{
    protected function casts(): array
    {
        // Échéance : UTC en base, heure de Paris seulement à l'affichage.
        return ['due_at' => UtcDateTime::class];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
