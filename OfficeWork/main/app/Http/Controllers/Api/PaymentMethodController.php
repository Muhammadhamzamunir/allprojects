<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PaymentMethod\StorePaymentMethodRequest;
use App\Http\Requests\Api\PaymentMethod\UpdatePaymentMethodRequest;
use App\Http\Resources\Api\PaymentMethodResource;
use App\Http\Services\Api\PaymentMethodService;
use App\Models\Api\PaymentMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PaymentMethodController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $paymentMethods = PaymentMethodService::get();
        return PaymentMethodResource::collection($paymentMethods);
    }

    /**
     * @param StorePaymentMethodRequest $request
     * @return PaymentMethodResource
     */
    public function store(StorePaymentMethodRequest $request): PaymentMethodResource
    {
        $paymentMethod = PaymentMethodService::create($request);
        return PaymentMethodResource::make($paymentMethod);
    }

    /**
     * @param PaymentMethod $paymentMethod
     * @return PaymentMethodResource
     */
    public function show(PaymentMethod $paymentMethod): PaymentMethodResource
    {
        return PaymentMethodResource::make($paymentMethod);
    }

    /**
     * @param UpdatePaymentMethodRequest $request
     * @param PaymentMethod $paymentMethod
     * @return PaymentMethodResource
     */
    public function update(UpdatePaymentMethodRequest $request, PaymentMethod $paymentMethod): PaymentMethodResource
    {
        $paymentMethod = PaymentMethodService::update($request, $paymentMethod);
        return PaymentMethodResource::make($paymentMethod);
    }

    /**
     * @param PaymentMethod $paymentMethod
     * @return JsonResponse
     */
    public function destroy(PaymentMethod $paymentMethod): JsonResponse
    {
        $paymentMethod->delete();
        return response()->json('Deleted Successfully');
    }
}
