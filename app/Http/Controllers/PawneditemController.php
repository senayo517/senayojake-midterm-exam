<?php

namespace App\Http\Controllers;

use App\Models\pawneditem;
use App\Services\PawnedItemService;
use Illuminate\Http\Request;

class PawneditemController extends Controller
{
    public function __construct(private readonly PawnedItemService $pawnedItemService)
    {
    }

    public function index()
    {
        return response()->json($this->pawnedItemService->all());
    }

    public function create()
    {
        return response()->json([
            'customer_id' => null,
            'category_id' => null,
            'item_description' => '',
            ...$this->pawnedItemService->options(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'category_id' => ['required', 'integer', 'exists:itemcategories,category_id'],
            'item_description' => ['required', 'string', 'max:10000'],
        ]);

        $pawnedItem = $this->pawnedItemService->create($validated);

        return response()->json($pawnedItem, 201);
    }

    public function show(pawneditem $pawned_item)
    {
        return response()->json($this->pawnedItemService->find($pawned_item));
    }

    public function edit(pawneditem $pawned_item)
    {
        return response()->json([
            'item' => $this->pawnedItemService->find($pawned_item),
            ...$this->pawnedItemService->options(),
        ]);
    }

    public function update(Request $request, pawneditem $pawned_item)
    {
        $validated = $request->validate([
            'customer_id' => ['sometimes', 'integer', 'exists:customers,id'],
            'category_id' => ['sometimes', 'integer', 'exists:itemcategories,category_id'],
            'item_description' => ['sometimes', 'string', 'max:10000'],
        ]);

        return response()->json($this->pawnedItemService->update($pawned_item, $validated));
    }

    public function destroy(pawneditem $pawned_item)
    {
        $this->pawnedItemService->delete($pawned_item);

        return response()->json(null, 204);
    }
}
