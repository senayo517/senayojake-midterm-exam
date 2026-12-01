<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PawnLoan extends pawn_loans
{
    protected $table = 'pawn_loans';

    public function pawnedItem(): BelongsTo
    {
        return $this->belongsTo(PawnedItem::class, 'pawned_item_id');
    }
}
