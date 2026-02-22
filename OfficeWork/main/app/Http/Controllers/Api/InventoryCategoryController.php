<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\InventoryCategory\StoreInventoryCategoryRequest;
use App\Http\Requests\Api\InventoryCategory\UpdateInventoryCategoryRequest;
use App\Http\Resources\Api\InventoryCategoryResource;
use App\Http\Resources\Api\InventoryResource;
use App\Http\Services\Database\InventoryCategoryService;
use App\Models\Admin\InventoryCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InventoryCategoryController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = InventoryCategoryService::build()->get();
        return InventoryCategoryResource::collection($categories);
    }


    /**
     * @param StoreInventoryCategoryRequest $request
     * @return AnonymousResourceCollection
     */
    public function store(StoreInventoryCategoryRequest $request): AnonymousResourceCollection
    {
        InventoryCategoryService::build()->create($request);
        $categories = InventoryCategoryService::build()->get();
        return InventoryCategoryResource::collection($categories);
    }


    /**
     * @param InventoryCategory $inventory_category
     * @return AnonymousResourceCollection
     */
    public function show(InventoryCategory $inventory_category): AnonymousResourceCollection
    {
        return InventoryResource::collection($inventory_category->inventoriesRecursive());
    }


    /**
     * @param UpdateInventoryCategoryRequest $request
     * @param InventoryCategory $inventory_category
     * @return AnonymousResourceCollection
     */
    public function update(UpdateInventoryCategoryRequest $request, InventoryCategory $inventory_category): AnonymousResourceCollection
    {
        InventoryCategoryService::build()->update($request, $inventory_category);
        $categories = InventoryCategoryService::build()->get();
        return InventoryCategoryResource::collection($categories);
    }


    /**
     * @param InventoryCategory $inventory_category
     * @return AnonymousResourceCollection
     */
    public function destroy(InventoryCategory $inventory_category): AnonymousResourceCollection
    {
        InventoryCategoryService::destroy($inventory_category);
        $categories = InventoryCategoryService::build()->get();
        return InventoryCategoryResource::collection($categories);

    }
}
