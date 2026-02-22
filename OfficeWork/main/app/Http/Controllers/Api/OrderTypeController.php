<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\OrderType\StoreOrderTypeRequest;
use App\Http\Requests\Api\OrderType\UpdateOrderTypeRequest;
use App\Http\Resources\Api\OrderTypeResource;
use App\Http\Services\Api\OrderTypeService;
use App\Models\Api\OrderType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderTypeController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $orderTypes = OrderTypeService::get();
        return OrderTypeResource::collection($orderTypes);
    }
    /**
     * @return JsonResponse
     */
    public function only(): JsonResponse
    {
        return new JsonResponse(OrderTypeService::get());
    }
    /**
     * @param StoreOrderTypeRequest $request
     * @return OrderTypeResource
     */
    public function store(StoreOrderTypeRequest $request): OrderTypeResource
    {
        $orderType = OrderTypeService::create($request);
        return OrderTypeResource::make($orderType);
    }

    /**
     * @param OrderType $orderType
     * @return OrderTypeResource
     */
    public function show(OrderType $orderType): OrderTypeResource
    {
        return OrderTypeResource::make($orderType);
    }

    /**
     * @param UpdateOrderTypeRequest $request
     * @param OrderType $orderType
     * @return OrderTypeResource
     */
    public function update(UpdateOrderTypeRequest $request, OrderType $orderType): OrderTypeResource
    {
        $orderType = OrderTypeService::update($request, $orderType);
        return OrderTypeResource::make($orderType);
    }

    /**
     * @param OrderType $orderType
     * @return JsonResponse
     */
    public function destroy(OrderType $orderType): JsonResponse
    {
        $orderType->delete();
        return response()->json(['message' => 'Order type successfully deleted.']);
    }
}
