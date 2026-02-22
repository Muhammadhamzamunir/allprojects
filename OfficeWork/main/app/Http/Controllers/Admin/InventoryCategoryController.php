<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\InventoryCategoryService;
use App\Models\Admin\InventoryCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\{Request, JsonResponse, RedirectResponse};

class InventoryCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = InventoryCategoryService::build()->get();
        return view('dashboard.pages.inventory.categories._all')->with(['categories' => $categories]);
    }

    /**
     * @return View
     */
    public function create(): View
    {
        return view('dashboard.pages.inventory.categories.add');
    }

    /**
     * @param InventoryCategory $inventoryCategory
     * @return JsonResponse
     */
    public function show(InventoryCategory $inventoryCategory): JsonResponse
    {
        $subcategories = $inventoryCategory->children->transform(function ($subcategory) {
            $subcategory->count = $subcategory->children->count();
            return $subcategory;
        });
        return response()->json(['data' => $subcategories]);
    }

    public function edit(InventoryCategory $inventoryCategory)
    {
        return view('dashboard.pages.inventory.categories.add')->with(['inventoryCategory' => $inventoryCategory]);
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'categories_data' => 'required'
        ]);
        InventoryCategoryService::build()->create($request);
        return redirect()->route('settings.inventory-category.index');
    }

    public function update(Request $request, InventoryCategory $inventoryCategory)
    {
        $request->validate([
            'categories_data' => 'required'
        ]);
        InventoryCategoryService::build()->update($request, $inventoryCategory);
        return redirect()->route('settings.inventory-category.index');
    }


    /**
     * @param InventoryCategory $inventoryCategory
     * @return RedirectResponse
     */
    public function destroy(InventoryCategory $inventoryCategory): RedirectResponse
    {
        $inventoryCategory->delete();
        return redirect()->route('inventory-category.index');
    }
}
