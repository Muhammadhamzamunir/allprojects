<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BalanceResource;
use App\Http\Resources\Api\BalanceSheetResource;
use App\Http\Services\Api\BalanceService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\Balance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BalanceController extends Controller
{

    public function index(Request $request)
    {
        $request->validate([
            'balanceable_type' => 'nullable|string|in:vendor,customer',
            'balanceable_id' => 'nullable|string',
            'month' => 'nullable|string',
        ]);

        if($request->has('balanceable_type') && $request->has('balanceable_id') && !is_null($request->input('balanceable_type') && !is_null($request->input('balanceable_id')))){
            return BalanceService::getBalances($request);
        }else{
            $preferences =  UserTablePreferenceService::get('balances');
            return BalanceSheetResource::collection(BalanceService::get($request))->additional(['preferences' => $preferences]);
        }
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
    public function show(Balance $balance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Balance $balance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Balance $balance)
    {
        //
    }
}
