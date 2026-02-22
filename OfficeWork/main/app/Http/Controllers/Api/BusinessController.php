<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Business\UpdateBusinessRequest;
use App\Http\Resources\Api\BusinessResource;
use App\Http\Services\Database\BusinessService;
use App\Models\Admin\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;

class BusinessController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  Business  $id
     * @return BusinessResource
     */
    public function show(Business $business): BusinessResource
    {
        return BusinessResource::make($business);
    }


    /**
     * @param UpdateBusinessRequest $request
     * @param Business $business
     * @return BusinessResource
     */
    public function update(UpdateBusinessRequest $request, $business): BusinessResource
    {
        $business = BusinessService::build()->updateBusiness($request, $business);
        return BusinessResource::make($business);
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
