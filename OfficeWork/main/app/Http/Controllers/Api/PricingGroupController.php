<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\PricingGroup\StorePricingGroupRequest;
use App\Http\Requests\Api\PricingGroup\UpdatePricingGroupRequest;
use App\Http\Resources\Api\PricingGroupResource;
use App\Http\Services\Api\PricingGroupService;
use App\Models\Api\PricingGroup;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PricingGroupController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $pricingGroups = PricingGroupService::get($request);
        return PricingGroupResource::collection($pricingGroups);
    }


    /**
     * @param StorePricingGroupRequest $request
     * @return PricingGroupResource
     */
    public function store(storePricingGroupRequest $request): PricingGroupResource
    {
        $pricingGroup = PricingGroupService::create($request->validated());
        return PricingGroupResource::make($pricingGroup);
    }


    /**
     * @param PricingGroup $pricingGroup
     * @return PricingGroupResource
     */
    public function show(PricingGroup $pricingGroup): PricingGroupResource
    {
        return PricingGroupResource::make($pricingGroup);
    }


    /**
     * @param UpdatePricingGroupRequest $request
     * @param PricingGroup $pricingGroup
     * @return PricingGroupResource
     */
    public function update(UpdatePricingGroupRequest $request, PricingGroup $pricingGroup): PricingGroupResource
    {
        $pricingGroup = PricingGroupService::update($pricingGroup, $request->validated());
        return PricingGroupResource::make($pricingGroup);
    }


    /**
     * @param PricingGroup $pricingGroup
     * @return JsonResponse
     */
    public function destroy(PricingGroup $pricingGroup): \Illuminate\Http\JsonResponse
    {
        PricingGroupService::delete($pricingGroup);
        return response()->json(['message' => 'Deleted Successfully'], 204);
    }
}
