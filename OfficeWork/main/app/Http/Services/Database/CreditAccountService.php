<?php

namespace App\Http\Services\Database;

use App\Models\Admin\CreditAccount;
use App\Models\Admin\CustomerQuote;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CreditAccountService
{

    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return CreditAccount::query();
    }

    /**
     * @return CreditAccountService
     */
    public static function build(): CreditAccountService
    {
        return new self();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function updateOrCreate($customer_id, $balance = 0.0): mixed
    {
        DB::transaction(function() use (&$credit_account, $customer_id, $balance)  {
            $credit_account = $this->query()->updateOrCreate(['id' => null],
                [
                'customer_id' => $customer_id,
                'balance' => $balance
            ]);
        });

      return  $credit_account->refresh();
    }

    public function depositOrRefund($credit_account, $data)
    {
//        dd($data);
        CreditAccountHistoryService::build()->store(collect($data));
        if("deposit" === $data->action){
            $credit_account->balance += (float)$data->transaction_amount;
            $credit_account->update();
        }

        if("refund" === $data->action){
            $credit_account->balance -= (float)$data->transaction_amount;
            $credit_account->update();
        }
    }

}
