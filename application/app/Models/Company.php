<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'registration_number', 'activity', 'email', 'phone', 'metadata'])]
class Company extends Model
{
    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}
