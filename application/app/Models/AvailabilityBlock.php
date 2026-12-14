<?php

namespace App\Models;

use App\Support\UtcDateTime;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['starts_at', 'ends_at', 'label', 'full_day', 'created_by'])]
class AvailabilityBlock extends Model
{
    protected function casts(): array
    {
        // Dates du calendrier : UTC en base, heure de Paris seulement à l'affichage.
        return ['starts_at' => UtcDateTime::class, 'ends_at' => UtcDateTime::class, 'full_day' => 'boolean'];
    }
}
