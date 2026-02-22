<?php

namespace App\Http\Services\Api;

use App\Models\Admin\TransactionRegister;
use App\Models\Admin\TransactionRegisterHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionRegisterService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return TransactionRegister::query();
    }

    /**
     * @return object|null
     */
    public static function get(): object|null
    {
        return self::build()->currentBranch()->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$register) {
           $register = self::build()->create([
               'name' => $request->name,
               'business_branch_id' => $request->business_branch_id,
           ]);
        });

        return $register->refresh();
    }

    /**
     * @param $request
     * @param $register
     * @return mixed
     */
    public static function update($request, $register): mixed
    {
        DB::transaction(function () use ($request, $register) {
         $register->update([
               'name' => $request->name,
           ]);
        });

        return $register->refresh();
    }

    public static function changeStatus($request, $register): mixed
    {
        DB::transaction(function () use ($request, $register) {
            TransactionRegisterHistory::create([
                'action' => $request->action,
                'denominations' => json_encode($request->denominations),
                'extra_amount' => $request->extra_amount ?? 0.0,
                'total_amount' =>  $request->total_amount,
                'note' =>  $request->note,
                'current_user' => Auth::user()->id,
                'transaction_register_id' => $register->id
            ]);
            $action = $request->action;
            if(in_array($action, ['open', 'closed'])){
                $register->update(['status' => $action]);
            }
        });

        return $register->refresh();
    }

    /**
     * @param $register
     * @return mixed
     */
    public static function calculateOpenRegisterCounts($register): mixed
    {
        $recentTransactions = $register->transaction_register_histories()
            ->where('created_at', '>=', function ($subQuery) use ($register) {
                // Subquery to get the timestamp of the last 'open' action
                $subQuery->selectRaw('MAX(created_at)')
                    ->from('transaction_register_histories')
                    ->where('action', 'open')
                    ->where('transaction_register_id', $register->id);
            })
            ->with('payment')
            ->orderByDesc('created_at')
            ->get();

        $payments = [];
        foreach ($recentTransactions as $recentTransaction) {
            if(is_null($recentTransaction->payment)){
                continue;
            }
            $payments[] = $recentTransaction->payment;
        }

        $payments = collect($payments)->groupBy(function ($payment){
            return $payment->payment_method;
        });

        $payment_methods_total =  $payments->map(function ($payment_method){
            return $payment_method->sum('payment_amount');
        });

        $payment_methods = PaymentMethodService::build()->get()->pluck('name')->values();
        $defaults = $payment_methods->flip()->map(function () {
            return 0.0;
        });

//        $payment_methods_total = collect($payment_methods_total)->union($defaults);
        $payment_methods_total = $payment_methods->mapWithKeys(fn ($method) => [
            $method => $payment_methods_total[$method] ?? 0.0
        ]);

        $payments->map( function ($payments, $key) use ($payment_methods_total){
            if ("mix" == $key){
                $payments->map(function ($payment) use ($payment_methods_total){
                    $cash_amount = $payment->cash->sum('payment_amount');
                    $payment_methods_total['cash'] += $cash_amount;
                    $card_amount = $payment->card->sum('payment_amount');
                    $payment_methods_total['card'] += $card_amount;
                });
            }
        });

        $actions = $recentTransactions->groupBy('action')->map(function ($group) {
            return $group->sum('total_amount');
        });

        foreach (array_diff(["payin", "payout", "open",], $actions->keys()->toArray()) as $key) {
            $actions[$key] = 0.0;
        }
        $charge_cash = $payment_methods_total['cash'];
        $payment_methods_total['cash'] =
            ($payment_methods_total['cash'] ?? 0)
            + ($actions['open'] ?? 0)
            + ($actions['payin'] ?? 0)
            - ($actions['payout'] ?? 0);

        $actions['charge'] = $charge_cash ?? 0;

        $today = now()->startOfDay();

        $closureCountToday = $register->transaction_register_histories()
            ->where('action', 'closed')
            ->where('created_at', '>=', $today)
            ->count();

        $closure_no = $closureCountToday + 1;

        return [
            'actions' => $actions,
            'payment_methods_total' => $payment_methods_total,
            'closure_no' => $closure_no,
            'opening_time' => $recentTransactions->last()?->created_at,
        ];
    }

    /**
     * @param $request
     * @param $register
     * @return mixed
     */
    public static function history($request, $register): mixed
    {
        $query_text = $request->input('query');

        $date_range =  !empty(json_decode($request->input('date_range'))) ? json_decode($request->input('date_range')) : [];

        $filters =  json_decode($request->input('filters'));

        $query = $register->transaction_register_histories()->whereIn('action', ['payin', 'payout', 'open', 'closed', 'charge', 'refund'])->when( !empty($date_range), function ($query) use ($date_range) {
            return $query->whereBetween('created_at', $date_range);
        })->when(!(is_null($query_text)), function ($query) use ($query_text) {
            $query->where('action','like', '%'.$query_text.'%')->orWhereHas('user', function ($query) use ($query_text) {
                $query->where('first_name', 'like', '%'.$query_text.'%')
                    ->orWHere('last_name', 'like', '%'.$query_text.'%')
                    ->orWhere('email', 'like', '%'.$query_text.'%');
            });
        })->when(!empty($filters), function ($query) use ($filters) {
            foreach ($filters as $filter) {
                if(!empty($filter->selected)){
                    if($filter->id == 'user'){
                        $query->whereIn('current_user', $filter->selected);
                    }
                    if($filter->id == 'type'){
                        $query->whereIn('action', $filter->selected);
                    }
                }

            }
        });

        return $query->orderBy('created_at', 'desc')->paginate($request->input('count', 10));
    }

    /**
     * @param $request
     * @param $register
     * @return void
     */
//    public static function update($request, $register): void
//    {
//        DB::transaction(function() use ($request, $register, &$register_history)  {
//            $register_history = TransactionRegisterHistory::create([
//                'action' => $request->action,
//                'denominations' => json_encode($request->denominations),
//                'extra_amount' => $request->extra_amount ?? 0.0,
//                'total_amount' =>  $request->total_amount,
//                'note' =>  $request->note,
//                'current_user' => Auth::user()->id,
//                'transaction_register_id' => $register->id
//            ]);
//            $action = $request->action;
//            if(in_array($action, ['open', 'closed'])){
//                $register->update(['status' => $action]);
//            }
//        });
//    }
}
