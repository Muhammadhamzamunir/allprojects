<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Discount\StoreDiscountRequest;
use App\Http\Requests\Api\Discount\UpdateDiscountRequest;
use App\Http\Resources\Api\DiscountResource;
use App\Http\Services\Api\DiscountService;
use App\Models\Admin\Discount;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DiscountController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $discounts = DiscountService::get($request);
        return DiscountResource::collection($discounts);
    }


    /**
     * @param StoreDiscountRequest $request
     * @return DiscountResource
     */
    public function store(StoreDiscountRequest $request): DiscountResource
    {
        $data = array_merge($request->validated());

       $discount = DiscountService::build()->create($data);
       return DiscountResource::make($discount);
    }


    /**
     * @param Discount $discount
     * @return DiscountResource
     */
    public function show(Discount $discount): DiscountResource
    {
        return DiscountResource::make($discount);
    }


    /**
     * @param UpdateDiscountRequest $request
     * @param Discount $discount
     * @return DiscountResource
     */
    public function update(UpdateDiscountRequest $request, Discount $discount): DiscountResource
    {
        $data = array_merge($request->validated());
        $discount->update($data);
        return  DiscountResource::make($discount);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
