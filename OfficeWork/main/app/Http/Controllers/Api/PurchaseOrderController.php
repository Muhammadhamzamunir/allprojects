<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PurchaseOrder\StorePurchaseOrderRequest;
use App\Http\Requests\Api\PurchaseOrder\UpdatePurchaseOrderRequest;
use App\Http\Resources\Api\PurchaseOrderResource;
use App\Http\Services\Api\PurchaseOrderService;
use App\Models\Admin\PurchaseOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Resources\Api\UserTablePreferenceResource;

class PurchaseOrderController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $purchase_orders = PurchaseOrderService::get($request);
        $preferences =  UserTablePreferenceService::get('purchase_orders');
        return PurchaseOrderResource::collection($purchase_orders)->additional(
            [
                'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
            ]);
    }

    /**
     * @param StorePurchaseOrderRequest $request
     * @return PurchaseOrderResource
     */
    public function store(StorePurchaseOrderRequest $request): PurchaseOrderResource
    {
        $purchase_order = PurchaseOrderService::create($request);
        return PurchaseOrderResource::make($purchase_order);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function groupOrder(Request $request): JsonResponse
    {
        PurchaseOrderService::createGroupOrder($request);
        return response()->json(['message' => 'Group order success'], 201);
    }

    /**
     * @param PurchaseOrder $purchase_order
     * @return PurchaseOrderResource
     */
    public function show(PurchaseOrder $purchase_order): PurchaseOrderResource
    {
        $purchase_order->load('purchase_order_item.inventory_item.inventory');
        return PurchaseOrderResource::make($purchase_order);
    }

    /**
     * @param UpdatePurchaseOrderRequest $request
     * @param PurchaseOrder $purchase_order
     * @return PurchaseOrderResource
     */
    public function update(UpdatePurchaseOrderRequest $request, PurchaseOrder $purchase_order): PurchaseOrderResource
    {
        $order = PurchaseOrderService::update($request, $purchase_order);
        return PurchaseOrderResource::make($order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
