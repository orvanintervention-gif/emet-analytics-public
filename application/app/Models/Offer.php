<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'name', 'description', 'half_day_price', 'full_day_price', 'included_items', 'is_bookable', 'payment_enabled', 'is_active'])]
class Offer extends Model
{
    protected function casts(): array
    {
        return [
            'half_day_price' => 'decimal:2', 'full_day_price' => 'decimal:2', 'included_items' => 'array',
            'is_bookable' => 'boolean', 'payment_enabled' => 'boolean', 'is_active' => 'boolean',
        ];
    }
}
