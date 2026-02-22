<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\PayrollCollectionResource;
use App\Http\Services\Api\PayrollService;
use App\Models\Api\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{


    public function index(Request $request)
    {
        $request->validate([
           'employee_id' => 'required|exists:users,id',
           'month' => 'nullable',
        ]);

        $payrolls = PayrollService::get($request);
        return PayrollCollectionResource::make($payrolls);
    }

    public function accrue(Request $request)
    {
        $request->validate([
           'payrolls' => 'required|array',
        ]);

        PayrollService::query()->accruePayrolls($request);
        return response()->json(['message' => 'Payrolls accrued']);
    }

    public function payAccrues(Request $request)
    {
        $request->validate([
           'payrolls' => 'required|array',
        ]);

        PayrollService::query()->payAccrues($request);
        return response()->json(['message' => 'Payrolls accrued']);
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
    public function show(Payroll $payroll)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payroll $payroll)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Payroll $payroll)
    {
        //
    }
}
