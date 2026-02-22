<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BusinessSettings\UpdateBusinessSettingsRequest;
use App\Http\Resources\Api\BusinessSettingsResource;
use App\Models\Admin\BusinessSettings;
use Illuminate\Http\Request;

class BusinessSettingsController extends Controller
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }


    /**
     * @param UpdateBusinessSettingsRequest $request
     * @param BusinessSettings $business_setting
     * @return BusinessSettingsResource
     */
    public function update(UpdateBusinessSettingsRequest $request, BusinessSettings $business_setting): BusinessSettingsResource
    {
        $data = array_merge($request->validated());
        $business_setting->update($data);

        return BusinessSettingsResource::make($business_setting);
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
