<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PawnedItem extends Model
{
    protected $table = 'pawneditems';

    protected $primaryKey = 'item_id';

    protected $fillable = [
        'customer_id',
        'category_id',
        'item_description',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(customer::class, 'customer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(itemcategory::class, 'category_id');
    }

    public function pawnLoans(): HasMany
    {
        return $this->hasMany(pawn_loans::class, 'pawned_item_id');
    }
}
