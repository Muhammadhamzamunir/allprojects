<?php

namespace App\Http\Controllers;

use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\BusinessSettingService;
use App\Models\Admin\BusinessSettings;
use Illuminate\Http\RedirectResponse;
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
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
        dd($request->all());
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\BusinessSettings  $businessSettings
     * @return \Illuminate\Http\Response
     */
    public function show(BusinessSettings $businessSettings)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\BusinessSettings  $businessSettings
     * @return \Illuminate\Http\Response
     */
    public function edit(BusinessSettings $businessSettings)
    {
        //
    }



    public function update(Request $request, BusinessSettings $business_setting)
    {
        $validated = $request->validate([
            "time_format" => "required",
            "time_zone" => "required",
            "date_format" => "required",
            "language" => "required",
            "currency" => "required",
            "price_format" => "required",
            "price_rounding" => "required",
            "tax_in_price" => "required",
            "costing_method" => "required",
        ]);

        BusinessSettingService::build()->update($validated, $business_setting);
        return redirect()->back()->with([]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\BusinessSettings  $businessSettings
     * @return \Illuminate\Http\Response
     */
    public function destroy(BusinessSettings $businessSettings)
    {
        //
    }

    public function get()
    {
        $businessSettings =  BusinessSettingService::query()->first();
        return response()->json($businessSettings);
    }
}
