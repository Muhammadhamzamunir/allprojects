<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Customer;
use App\Models\Admin\CustomerQuote;
use App\Models\Admin\Quote;
use App\Models\Admin\QuoteItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerQuoteService
{
    /**
     * @return CustomerQuote
     */
    public static function query(): CustomerQuote
    {
        return new CustomerQuote();
    }

    /**
     * @return CustomerQuoteService
     */
    public static function build(): CustomerQuoteService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public function getAll(): mixed
    {
        return $this->query()->where([
            ['business_branch_id', app('branch')->id],
            ['status','!=', 'converted']
        ])->latest()->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function store($request): mixed
    {
        DB::transaction(function() use (&$customerQuote, $request)  {
            $customerQuote = CustomerQuote::updateOrCreate(['id' => $request->customer_quote_id],
                [
                'fault_item_id' =>  $request->fault_item_id,
                'customer_id' => $request->customer_id,
                'business_branch_id' => app('branch')->id
            ]);
        });

      return  $customerQuote->refresh();
    }

    public function create($customer_quote_id, $request){
        DB::transaction(function() use (&$customerQuote, $customer_quote_id, $request)  {
            $customerQuote = CustomerQuote::updateOrCreate(['id' => $customer_quote_id],
                [
                'business_branch_id' => app('branch')->id,
                'status' => $request->status,
                'note' => $request->internal_note,
            ]);
        });

        return  $customerQuote->refresh();
    }

}
