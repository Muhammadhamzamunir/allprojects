<?php

namespace App\Http\Services\Database;

use App\Enums\TransactionRegisterStatusEnum;
use App\Models\Admin\TransactionRegister;
use App\Models\Admin\TransactionRegisterHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionRegisterService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return TransactionRegister::query();
    }

    /**
     * @return TransactionRegisterService
     */
    public static function query(): TransactionRegisterService
    {
        return new self();
    }

    /**
     * @param $branch_id
     * @return Builder[]|Collection
     */
    public function get($branch_id=null): Collection|array
    {
        $query = $this->build();
        $query->when(isset($branch_id), function ($query) use ($branch_id){
            $query->where('business_branch_id', $branch_id);
        });
        return $query->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function updateOrCreate($request): mixed
    {
        DB::transaction(function() use ($request, &$register)  {
            $register = $this->build()->updateOrCreate([ 'id' => $request->register_id],[
                'name' =>  $request->name,
                'business_branch_id' =>  $request->business_branch_id,
            ]);
            if ($request->has('sales_persons')){
                $register->users()->sync($request->sales_persons);
            }
        });
        return $register->refresh();
    }

    /**
     * @param $request
     * @return void
     */
    public function storeTransactionRegisterHistory($request): void
    {
        if(in_array($request->action, [TransactionRegisterStatusEnum::CLOSED->value])){
            $extras = json_encode($request->only(['calculated', 'counted', 'short_over']));
        }
        DB::transaction(function() use ($request, &$register_history)  {
            $register_history = TransactionRegisterHistory::create([
                'action' => $request->action,
                'till' => $request->till,
                'extra_till_amount' => $request->extra_amount == null ? 0.0 : $request->extra_amount,
                'total_amount' => $request->action === 'closed' ? $request->counted :  ($request->total_amount ?? 0.0) ,
                'current_user' => Auth::user()->id,
                'payment_id' => $request->payment_id,
                'transaction_register_id' => $request->transaction_register_id
            ]);
        });
    }
}
