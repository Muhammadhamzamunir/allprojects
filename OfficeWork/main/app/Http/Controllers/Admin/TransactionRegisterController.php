<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\PaymentService;
use App\Http\Services\Database\TransactionRegisterService;
use App\Models\Admin\TransactionRegister;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionRegisterController extends Controller
{
    /**
     * @return Application|Factory|View
     */
    public function index(): View|Factory|Application
    {
        $registers = TransactionRegisterService::query()->get(app('branch')->id);
        return view('dashboard.pages.registers._all')->with(['registers' => $registers]);
    }

    /**
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        TransactionRegisterService::query()->updateOrCreate($request->merge(['business_branch_id' => app('branch')->id]));
        $registers = TransactionRegisterService::query()->get(app('branch')->id);

        if ($request->ajax()){
            return response()->json(['data' => $registers]);
        }
        return redirect()->back()->with(['registers' => $registers]);
    }

    /**
     * @param Request $request
     * @param TransactionRegister $transactionRegister
     * @return Application|Factory|View
     */
    public function show(Request $request, TransactionRegister $transactionRegister): View|Factory|Application
    {
        $action = $request->action;

        if (!in_array($action, ['open', 'closed', 'payin', 'payout', 'history'])) {
            throw new \InvalidArgumentException("Invalid action: $action");
        }

        $start = $request->start;
        $end = $request->end;
        $payment_methods_total = [];
        $transaction_register_histories = null;
        $last_opened_history = null;
        /* Calculation while Register CLOSE */
        if(in_array($action, ['closed'])){

            $last_opened_history = $transactionRegister->transaction_register_histories->where('action', 'open')->sortByDesc('created_at')->first();

            $payments = PaymentService::build()->getPayments($last_opened_history->created_at, Carbon::now(), $transactionRegister->id)->groupBy(function ($payment){
                return $payment->payment_method;
            });

            $payment_methods_total =  $payments->map(function ($payment_method){
                return $payment_method->sum('payment_amount');
            });

            foreach (array_diff(["account", "cash", "credit card", "debit card", "mix"], $payment_methods_total->keys()->toArray()) as $payment_method) {
                $payment_methods_total[$payment_method] = 0.0;
            }

            $payments->map( function ($payments, $payment_method) use ($payment_methods_total){
                if ("mix" == $payment_method){
                    $payments->map(function ($payment) use ($payment_methods_total){
                        $cash_amount = $payment->cash->sum('max_cash');
                        $payment_methods_total['cash'] += $cash_amount;

                        $credit_point_amount = $payment->credit_point->sum('max_points');

                        $payment_methods_total['gift card'] += $credit_point_amount;
                        $card_amount = $payment->card->sum('payment_amount');
                        $payment_methods_total['credit / debit card'] += $card_amount;
                    });
                }
            });


            $transaction_register_histories = $transactionRegister->transaction_register_histories->whereBetween('created_at',
                [Carbon::parse($last_opened_history?->created_at->toDateTimeString()) , Carbon::now()->toDateTimeString()]
            )->sortByDesc('created_at');

            $transaction_register_histories->where('action', 'payout')->first();
            $payment_methods_total['opening'] = $last_opened_history->total_amount;
            $payment_methods_total['payin'] =   $transaction_register_histories->where('action', 'payin')->first()?->total_amount ?? 0.0;
            $payment_methods_total['payout'] = $transaction_register_histories->where('action', 'payout')->first()?->total_amount ?? 0.0;
            $cash_total = ($payment_methods_total['payin'] + $payment_methods_total['opening']) - $payment_methods_total['payout'];
            $payment_methods_total['cash-total']  = $cash_total + $payment_methods_total['cash'];
            $payment_methods_total['total']  = $payment_methods_total['cash-total'] +
            $payment_methods_total['account'] +  $payment_methods_total['credit card'] +  $payment_methods_total['debit card'];

        }

        /* Register History */
        if(in_array($action, ['history'])){
            $transaction_register_histories = $transactionRegister->transaction_register_histories->when($start, function ($query) use($start, $end) {
                return $query->whereBetween('created_at' , [Carbon::parse($start)->toDateTimeString() , Carbon::parse($end)->toDateTimeString()]);
            })->sortByDesc('created_at');
        }
        $viewPath = 'dashboard.pages.registers.' . $action;
        return view($viewPath)->with([
            'transaction_register' => $transactionRegister,
            'transaction_register_histories' => $transaction_register_histories,
            'payments' => collect($payment_methods_total),
            'users' => \App\Http\Services\Database\UserService::build()->getCurrentBusinessBranchUsers(),
            'start' => $request->has('start') ? $request->start : ($last_opened_history?->created_at->toDateTimeString() ?? Carbon::today()->toDateTimeString()),
            'end' => $request->has('end') ? $request->end : Carbon::now()->toDateTimeString(),
        ]);
    }

    /**
     * @param Request $request
     * @param TransactionRegister $transactionRegister
     * @return RedirectResponse
     */
    public function update(Request $request, TransactionRegister $transactionRegister): RedirectResponse
    {
        TransactionRegisterService::query()->storeTransactionRegisterHistory($request->merge(['transaction_register_id' => $transactionRegister->id]));
        if (in_array($request->action, ['open', 'closed'])){
            $transactionRegister->update([
                'status' => $request->action
            ]);
        }

        return redirect()->route('transaction-register.index');
    }

    /**
     * @param TransactionRegister $transactionRegister
     * @return RedirectResponse
     */
    public function destroy(TransactionRegister $transactionRegister): RedirectResponse
    {
        $transactionRegister->delete();
        return redirect()->back()->with(['registers' => TransactionRegisterService::query()->get(app('branch')->id)]);
    }
}
