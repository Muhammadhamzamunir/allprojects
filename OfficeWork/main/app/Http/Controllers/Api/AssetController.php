<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\AssetResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\AssetService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\Asset;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AssetController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->validate($request , $data = [
            'count' => ['integer'],
            'page' => ['integer']
        ]);

        $assets = AssetService::get($request);
        $preferences =  UserTablePreferenceService::get('assets');
        return AssetResource::collection($assets)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }


    /**
     * @param Request $request
     * @return AssetResource
     */
    public function store(Request $request): AssetResource
    {
        $asset = AssetService::createORUpdate($request, null);
        return AssetResource::make($asset);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }


    /**
     * @param Request $request
     * @param Asset $asset
     * @return AssetResource
     */
    public function update(Request $request, Asset $asset): AssetResource
    {
        $asset = AssetService::createORUpdate($request, $asset);
        return AssetResource::make($asset);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
