<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\GRNs\StoreGRNRequest;
use App\Http\Requests\Api\GRNs\UpdateGRNRequest;
use App\Http\Resources\Api\GRNPurchaseOrderItemResource;
use App\Http\Resources\Api\GRNResource;
use App\Http\Services\Api\GRNService;
use App\Models\Api\GRN;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GRNController extends Controller
{

    /**
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $grn = GRNService::get();
        return GRNResource::collection($grn);
    }


    /**
     * @param StoreGRNRequest $request
     * @return AnonymousResourceCollection
     */
    public function store(StoreGRNRequest $request): AnonymousResourceCollection
    {
        $grn = GRNService::create($request);
        return GRNPurchaseOrderItemResource::collection($grn->purchaseOrderItems);
    }

    /**
     * @param GRN $gRN
     * @return GRNResource
     */
    public function show(GRN $gRN): GRNResource
    {
        return GRNResource::make($gRN);
    }

    /**
     * @param UpdateGRNRequest $request
     * @param GRN $gRN
     * @return GRNResource
     */
    public function update(UpdateGRNRequest $request, GRN $gRN): GRNResource
    {
        $grn = GRNService::update($request, $gRN);
        return GRNResource::make($grn);
    }

    /**
     * @param GRN $gRN
     * @return JsonResponse
     */
    public function destroy(GRN $gRN): JsonResponse
    {
        $gRN->delete();
        return response()->json([ 'message' => 'Deleted Successfully'], 204);
    }
}
