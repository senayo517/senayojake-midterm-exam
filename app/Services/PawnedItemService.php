<?php

namespace App\Services;

use App\Models\customer;
use App\Models\itemcategory;
use App\Models\pawneditem;
use Illuminate\Database\Eloquent\Collection;

class PawnedItemService
{
    public function all(): Collection
    {
        return pawneditem::query()
            ->with(['customer', 'category'])
            ->withCount('pawnLoans')
            ->orderByDesc('created_at')
            ->get();
    }

    public function options(): array
    {
        return [
            'customers' => customer::query()->orderBy('customer_name')->get(['id', 'customer_id_no', 'customer_name']),
            'categories' => itemcategory::query()->orderBy('categorgy_name')->get(['category_id', 'categorgy_name']),
        ];
    }

    public function create(array $data): pawneditem
    {
        return pawneditem::create($data);
    }

    public function find(pawneditem $pawnedItem): pawneditem
    {
        return $pawnedItem->load(['customer', 'category'])->loadCount('pawnLoans');
    }

    public function update(pawneditem $pawnedItem, array $data): pawneditem
    {
        $pawnedItem->update($data);

        return $pawnedItem->fresh()->load(['customer', 'category'])->loadCount('pawnLoans');
    }

    public function delete(pawneditem $pawnedItem): void
    {
        $pawnedItem->delete();
    }
}
