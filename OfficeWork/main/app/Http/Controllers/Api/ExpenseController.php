<?php

namespace App\Http\Controllers\Api;

use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Expense\StoreExpenseRequest;
use App\Http\Requests\Api\Expense\UpdateExpenseRequest;
use App\Http\Resources\Api\ExpenseResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\ExpenseService;
use App\Http\Services\Api\PayrollService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Api\Expense;
use App\Models\Api\UserTablePreference;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use function Laravel\Prompts\note;

class ExpenseController extends Controller
{

    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $expenses = ExpenseService::get($request);
        $preferences =  UserTablePreferenceService::get('expenses');
        return ExpenseResource::collection($expenses)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }


    /**
     * @param StoreExpenseRequest $request
     * @return ExpenseResource
     */
    public function store(StoreExpenseRequest $request): ExpenseResource
    {
        $data = $request->validated();
        $expense = ExpenseService::create($data);
        if(in_array($data['payment_method'], ['due_to_balance', 'balance_adjustment'])){
            $client = $expense->expensable;
            $client->balances()->create([
                'amount' => -($expense->total),
                'referenceable_id' => $expense->id,
                'referenceable_type' => get_class($expense),
            ]);
        }else{
            Helper::Transaction($expense, 0, $expense->total, 0, [
                'type' => 'expense' ,
                'payment_method' => data_get($data, 'payment_method'),
                'action' => data_get($data, 'reference_no'),
                'description' => implode(', ', array_column(json_decode(  data_get($data, 'items'), true), 'reason')),
            ]);
        }

        if(data_get($data, 'payrolls')){
            PayrollService::query()->payAccrues($request);
        }

        return ExpenseResource::make($expense);
    }

    /**
     * Display the specified resource.
     */
    public function show(Expense $expense)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Expense $expense)
    {
        //
    }
}
