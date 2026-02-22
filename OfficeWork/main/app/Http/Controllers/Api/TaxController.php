<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Tax\StoreTaxRequest;
use App\Http\Requests\Api\Tax\UpdateTaxRequest;
use App\Http\Resources\Api\TaxResource;
use App\Http\Services\Api\TaxService;
use App\Models\Admin\Tax;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TaxController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $taxes = TaxService::get($request);
        return TaxResource::collection($taxes);
    }


    /**
     * @param StoreTaxRequest $request
     * @return TaxResource
     */
    public function store(StoreTaxRequest $request): TaxResource
    {
        $data = array_merge($request->validated(), [
            'business_branch_id' => $request->input('branch')
        ]);
        $tax= TaxService::create($data);
        return TaxResource::make($tax);
    }


    /**
     * @param Tax $tax
     * @return TaxResource
     */
    public function show(Tax $tax): TaxResource
    {
        return TaxResource::make($tax);
    }


    public function update(UpdateTaxRequest $request, Tax $tax)
    {
        $tax = TaxService::update($tax, $request->validated());
        return TaxResource::make($tax);
    }


    /**
     * @param Tax $tax
     * @return JsonResponse
     */
    public function destroy(Tax $tax): JsonResponse
    {
        $tax->delete();
        return response()->json(['message' => 'Successfully Deleted']);
    }
}
