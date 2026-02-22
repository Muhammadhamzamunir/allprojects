<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Brand\StoreBrandRequest;
use App\Http\Requests\Api\Brand\UpdateBrandRequest;
use App\Http\Resources\Api\BrandResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Services\Database\BrandService;
use App\Models\Admin\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BrandController extends Controller
{

    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $brands = BrandService::query()->get($request);
        $preferences =  UserTablePreferenceService::get('brands');
        return BrandResource::collection($brands)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }


    /**
     * @param StoreBrandRequest $request
     * @return BrandResource
     */
    public function store(StoreBrandRequest $request): BrandResource
    {
        $brand = BrandService::query()->store($request);
        return BrandResource::make($brand);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }


    /**
     * @param UpdateBrandRequest $request
     * @param Brand $brand
     * @return BrandResource
     */
    public function update(UpdateBrandRequest $request, Brand $brand): BrandResource
    {
        $brand = BrandService::query()->update($request, $brand);
        return BrandResource::make($brand);
    }


    /**
     * @param Brand $brand
     * @return JsonResponse
     */
    public function destroy(Brand $brand): \Illuminate\Http\JsonResponse
    {
        $brand = BrandService::destroy($brand);
        return response()->json(null, 204);
    }
}
