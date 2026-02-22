<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\RMAResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\RMAService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\RMA;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RMAController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        $rmas = RMAService::get($request);
        $preferences =  UserTablePreferenceService::get('rmas');
        return RMAResource::collection($rmas)->additional(['preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(RMA $rMA)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RMA $rMA)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RMA $rMA)
    {
        //
    }
}
