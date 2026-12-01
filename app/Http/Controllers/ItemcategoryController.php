<?php

namespace App\Http\Controllers;

use App\Models\itemcategory;
use App\Services\ItemCategoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemcategoryController extends Controller
{
    public function __construct(private readonly ItemCategoryService $itemCategoryService)
    {
    }

    public function index()
    {
        return response()->json($this->itemCategoryService->all());
    }

    public function create()
    {
        return response()->json(['categorgy_name' => '']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'categorgy_name' => ['required', 'string', 'max:255', Rule::in(['Jewelry', 'Electronics']), Rule::unique('itemcategories', 'categorgy_name')],
        ]);

        $itemCategory = $this->itemCategoryService->create($validated);

        return response()->json($itemCategory, 201);
    }

    public function show(itemcategory $item_category)
    {
        return response()->json($this->itemCategoryService->find($item_category));
    }

    public function edit(itemcategory $item_category)
    {
        return response()->json($this->itemCategoryService->find($item_category));
    }

    public function update(Request $request, itemcategory $item_category)
    {
        $validated = $request->validate([
            'categorgy_name' => ['sometimes', 'string', 'max:255', Rule::in(['Jewelry', 'Electronics']), Rule::unique('itemcategories', 'categorgy_name')->ignore($item_category->getKey())],
        ]);

        return response()->json($this->itemCategoryService->update($item_category, $validated));
    }

    public function destroy(itemcategory $item_category)
    {
        if (! $this->itemCategoryService->canDelete($item_category)) {
            return response()->json([
                'message' => 'This category cannot be deleted while it is assigned to pawned items or loans.',
            ], 409);
        }

        $this->itemCategoryService->delete($item_category);

        return response()->json(null, 204);
    }
}
