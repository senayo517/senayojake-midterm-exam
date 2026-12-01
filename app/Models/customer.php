<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class customer extends Model
{
    protected $fillable = [
        'customer_id_no',
        'customer_name',
    ];

    public function pawnedItems(): HasMany
    {
        return $this->hasMany(pawneditem::class, 'customer_id');
    }

    public function pawnLoans(): HasMany
    {
        return $this->hasMany(pawn_loans::class, 'customer_id_no', 'customer_id_no');
    }
}
