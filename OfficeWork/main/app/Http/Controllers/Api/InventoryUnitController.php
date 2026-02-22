<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\InventoryUnit\StoreInventoryUnitRequest;
use App\Http\Requests\Api\InventoryUnit\UpdateInventoryUnitRequest;
use App\Http\Resources\Api\InventoryUnitResource;
use App\Http\Services\Api\InventoryUnitService;
use App\Models\Api\InventoryUnit;

class InventoryUnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $inventoryUnits  = InventoryUnitService::query()->get();
        return InventoryUnitResource::collection($inventoryUnits);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInventoryUnitRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(InventoryUnit $inventoryUnit)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInventoryUnitRequest $request, InventoryUnit $inventoryUnit)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InventoryUnit $inventoryUnit)
    {
        //
    }
}
