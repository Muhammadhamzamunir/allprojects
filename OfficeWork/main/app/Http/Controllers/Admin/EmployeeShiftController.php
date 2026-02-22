<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\EmployeeShiftService;
use App\Models\Admin\EmployeeShift;
use Illuminate\Http\Request;

class EmployeeShiftController extends Controller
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
        EmployeeShiftService::query()->updateOrCreate($request);
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\EmployeeShift  $emplyeeShift
     * @return \Illuminate\Http\Response
     */
    public function show(EmployeeShift $emplyeeShift)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\EmployeeShift  $emplyeeShift
     * @return \Illuminate\Http\Response
     */
    public function edit(EmployeeShift $emplyeeShift)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Admin\EmployeeShift  $emplyeeShift
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, EmployeeShift $emplyeeShift)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\EmployeeShift  $emplyeeShift
     * @return \Illuminate\Http\Response
     */
    public function destroy(EmployeeShift $emplyeeShift)
    {
        //
    }
}
