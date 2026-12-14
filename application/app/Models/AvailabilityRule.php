<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['weekday', 'channel', 'starts_at', 'ends_at', 'duration_minutes', 'buffer_minutes', 'minimum_notice_minutes', 'is_active'])]
class AvailabilityRule extends Model
{
    protected function casts(): array
    {
        return ['weekday' => 'integer', 'is_active' => 'boolean'];
    }
}
