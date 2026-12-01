<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class itemcategory extends Model
{
    protected $primaryKey = 'category_id';

    protected $fillable = [
        'categorgy_name',
    ];

    public function pawnedItems(): HasMany
    {
        return $this->hasMany(pawneditem::class, 'category_id');
    }

    public function pawnLoans(): HasMany
    {
        return $this->hasMany(pawn_loans::class, 'item_category', 'categorgy_name');
    }
}
