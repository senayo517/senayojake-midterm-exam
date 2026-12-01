<?php

namespace App\Services;

use App\Models\itemcategory;
use Illuminate\Database\Eloquent\Collection;

class ItemCategoryService
{
    public function all(): Collection
    {
        return itemcategory::query()->withCount(['pawnedItems', 'pawnLoans'])->orderBy('categorgy_name')->get();
    }

    public function create(array $data): itemcategory
    {
        return itemcategory::create($data);
    }

    public function find(itemcategory $itemCategory): itemcategory
    {
        return $itemCategory->loadCount(['pawnedItems', 'pawnLoans']);
    }

    public function update(itemcategory $itemCategory, array $data): itemcategory
    {
        $itemCategory->update($data);

        return $itemCategory->fresh()->loadCount(['pawnedItems', 'pawnLoans']);
    }

    public function canDelete(itemcategory $itemCategory): bool
    {
        return ! $itemCategory->pawnedItems()->exists()
            && ! $itemCategory->pawnLoans()->exists();
    }

    public function delete(itemcategory $itemCategory): void
    {
        $itemCategory->delete();
    }
}
