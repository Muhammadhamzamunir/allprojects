<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\TransactionResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\TransactionService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\Transaction;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TransactionController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $transactionsResult = TransactionService::get($request);
        $preferences = UserTablePreferenceService::get('transactions');

        $response = [
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ];

        if ($request->input('stats')) {
            $response['stats'] = $transactionsResult['stats'] ?? [];
            $records = $transactionsResult['data'] ?? [];
        } else {
            $records = $transactionsResult;
        }

        return TransactionResource::collection($records)->additional($response);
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
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }
}
