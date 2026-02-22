<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRefundRequest;
use App\Http\Requests\UpdateRefundRequest;
use App\Http\Resources\Api\RefundResource;
use App\Http\Resources\Api\RMAResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\RefundService;
use App\Http\Services\Api\RMAService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\Refund;
use Illuminate\Http\Request;

class RefundController extends Controller
{

    public function index(Request $request)
    {
        $refunds = RefundService::get($request);
        $preferences =  UserTablePreferenceService::get('refunds');
        return RefundResource::collection($refunds)->additional(['preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRefundRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Refund $refund)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRefundRequest $request, Refund $refund)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Refund $refund)
    {
        //
    }
}
