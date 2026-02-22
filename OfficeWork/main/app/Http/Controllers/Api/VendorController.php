<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Vendor\StoreVendorRequest;
use App\Http\Requests\Api\Vendor\UpdateVendorRequest;
use App\Http\Resources\Api\BrandResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Resources\Api\VendorResource;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Services\Database\VendorService;
use App\Models\Admin\Vendor;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class VendorController extends Controller
{
    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $data = $request->validate([
            'query' => 'nullable|string',
            'count' => 'nullable|integer',
            'date_range' => 'nullable|string',
            'filters' => 'nullable|string',
            'paginate_type' => 'nullable|string',
        ]);
        $vendors = VendorService::get($data);
        $preferences =  UserTablePreferenceService::get('vendors');
        return VendorResource::collection($vendors)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }


    /**
     * @param StoreVendorRequest $request
     * @return VendorResource
     */
    public function store(StoreVendorRequest $request): VendorResource
    {
        $vendor = VendorService::store($request);
        return VendorResource::make($vendor);
    }


    /**
     * @param Vendor $vendor
     * @return VendorResource
     */
    public function show(Vendor $vendor): VendorResource
    {
        return VendorResource::make($vendor);
    }


    /**
     * @param UpdateVendorRequest $request
     * @param Vendor $vendor
     * @return VendorResource
     */
    public function update(UpdateVendorRequest $request, Vendor $vendor): VendorResource
    {
        $vendor = VendorService::update($request, $vendor);
        return VendorResource::make($vendor);
    }


    public function destroy(Vendor $vendor): \Illuminate\Http\JsonResponse
    {
        $vendor = VendorService::destroy($vendor);
        return response()->json(null, 204);
    }
}
