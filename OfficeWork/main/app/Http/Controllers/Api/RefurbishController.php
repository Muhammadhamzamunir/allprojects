<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Requests\Api\Refurbish\StoreRefurbishRequest;
use App\Http\Requests\Api\Refurbish\UpdateRefurbishRequest;
use App\Http\Resources\Api\CustomerQuote\RefurbishResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\RefurbishService;
use App\Models\Api\Refurbish;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RefurbishController extends Controller
{

    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $refurbishes = RefurbishService::query()->get($request);
        $preferences = UserTablePreferenceService::get('refurbishes');
        return RefurbishResource::collection($refurbishes)->additional(['preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),]);
    }


    /**
     * @param StoreRefurbishRequest $request
     * @return RefurbishResource
     */
    public function store(StoreRefurbishRequest $request): RefurbishResource
    {
        $data = array_merge($request->validated(), ['business_branch_id' => $request->branch]);
        $refurbish = RefurbishService::query()->create($data);
        return RefurbishResource::make($refurbish);
    }


    /**
     * @param Refurbish $refurbish
     * @return RefurbishResource
     */
    public function show(Refurbish $refurbish): RefurbishResource
    {
        return RefurbishResource::make($refurbish);
    }


    /**
     * @param UpdateRefurbishRequest $request
     * @param Refurbish $refurbish
     * @return RefurbishResource
     * @throws \Throwable
     */
    public function update(UpdateRefurbishRequest $request, Refurbish $refurbish)
    {
        $data = array_merge($request->validated(), ['status' => 'refurbished']);
        RefurbishService::query()->update($data, $refurbish);
        return RefurbishResource::make($refurbish);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Refurbish $refurbish)
    {
        //
    }
}
