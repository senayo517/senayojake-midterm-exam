<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class pawn_loans extends Model
{
    protected $table = 'pawn_loans';

    protected $fillable = [
        'pawned_item_id',
        'customer_id_no',
        'customer_name',
        'item_category',
        'item_description',
        'appraised_value',
        'loan_amount',
        'monthly_interest_rate',
        'loan_date',
        'maturity_date',
        'interest_due',
        'loan_status',
    ];

    protected $casts = [
        'pawned_item_id' => 'integer',
        'appraised_value' => 'decimal:2',
        'loan_amount' => 'decimal:2',
        'monthly_interest_rate' => 'decimal:2',
        'interest_due' => 'decimal:2',
        'loan_date' => 'date',
        'maturity_date' => 'date',
    ];

    public function pawnedItem(): BelongsTo
    {
        return $this->belongsTo(PawnedItem::class, 'pawned_item_id', 'item_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(customer::class, 'customer_id_no', 'customer_id_no');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(itemcategory::class, 'item_category', 'categorgy_name');
    }
}
