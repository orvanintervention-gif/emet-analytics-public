<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['lead_id', 'provider', 'quoted_amount', 'currency', 'quote_date', 'objective', 'document_path', 'document_name', 'transmission_authorized_at', 'status'])]
class QuoteSubmission extends Model
{
    protected function casts(): array
    {
        return [
            'quoted_amount' => 'decimal:2',
            'quote_date' => 'date',
            'transmission_authorized_at' => 'datetime',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }
}
