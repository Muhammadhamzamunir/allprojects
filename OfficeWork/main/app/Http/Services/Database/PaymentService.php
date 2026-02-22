<?php

namespace App\Http\Services\Database;

use App\Enums\PaymentStatusEnum;
use App\Http\Services\Api\PaymentMethodService;
use App\Models\Admin\Card;
use App\Models\Admin\Cash;
use App\Models\Admin\CreditPoint;
use App\Models\Admin\Payment;
use App\Models\Admin\TransactionRegisterHistory;
use App\Models\Api\Paymentable;
use App\Models\CreditCard;
use App\Models\DebitCard;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe;

class PaymentService
{

    /**
     * @return Payment
     */
    public static function query(): Payment
    {
        return new Payment();
    }

    /**
     * @return PaymentService
     */
    public static function build(): PaymentService
    {
        return new self();
    }

    public function createPayment($data, $client_id = null)
    {
        $nonZeroPayments = array_filter( data_get($data,'inputValues'), function($value) {
            return $value != 0;
        });

        if (count($nonZeroPayments) > 1) {
            $paymentMethodIdentifier = 'mix';
            $paymentAmount = 0.0;
        } else {
            $paymentMethodIdentifier = key($nonZeroPayments);
            $paymentAmount = current($nonZeroPayments);
        }

        $payment = Payment::create([
            'payment_type'           => data_get($data,'payment_type'),
            'status'                 => data_get($data,'payment_status'),
            'billing_type'           => data_get($data,'billing_type'),
            'payment_method'         => $paymentMethodIdentifier,
            'total_amount'           => (float) data_get($data,'total_amount'),
            'payment_amount'         => (float) data_get($data,'payment'),
            'transaction_register_id'=> data_get($data,'transaction_register_id'),
            'work_order_id'          => data_get($data,'work_order_id'),
            'invoice_id'             => data_get($data,'invoice_id'),
            'sale_id'                => data_get($data,'sale_id'),
            'client_id'            => $client_id,
            'business_branch_id'     => branch()->id,
        ]);


        if(!data_get($data,'pay_later')){
             TransactionRegisterHistory::create([
                'action'                  => data_get($data,'action'),
                'till'                    => json_encode(data_get($data,'till',  [])),
                'extra_amount'            => data_get($data,'extra_amount', 0.0),
                'total_amount'            => (data_get($data,'action') === 'deposit' || data_get($data,'action') === 'pre_payment')
                    ?  data_get($data,'payment')
                    : data_get($data,'payment',  0.0),
                'current_user'            => Auth::id(),
                'payment_id'              => $payment->id,
                'note'                    => data_get($data,'note'),
                'transaction_register_id' =>  data_get($data,'transaction_register_id'),
            ]);
        }

        if ($paymentMethodIdentifier === 'mix') {
            foreach ($nonZeroPayments as $methodName => $amount) {
                $paymentMethod = PaymentMethodService::build()->where('name', '=', $methodName)->first();
                if ($paymentMethod) {
                    $metadata = ['amount' => $amount];

                    if ($methodName === 'cash') {
                        $metadata['till'] = data_get($data,'till',  []);
                    }

                    $payment->payment_methods()->attach($paymentMethod->id, [
                        'metadata' => json_encode($metadata)
                    ]);
                }
            }
        } else {
            $paymentMethod = PaymentMethodService::build()->where('name', '=', $paymentMethodIdentifier)->first();
            if ($paymentMethod) {
                $metadata = ['amount' => $paymentAmount];

                if ($paymentMethodIdentifier === 'cash') {
                    $metadata['till'] = json_encode(data_get($data,'till',  []));
                }

                $payment->payment_methods()->attach($paymentMethod->id, [
                    'metadata' => json_encode($metadata)
                ]);
            }
        }

        return $payment;
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function storePayment(Request $request, $credit_account): mixed
    {
        $payment = Payment::create([
            'status' =>  PaymentStatusEnum::PAID->value,
            'billing_type' => $request->billing_type,
            'payment_method' => $request->payment_method,
            'total_amount' => $request->total,
            'payment_amount' => $request->payment,
            'balance_amount' => $request->balance,
            'transaction_register_id' => app('register')->id,
            'business_branch_id' => app('branch')->id
        ]);

        TransactionRegisterService::query()->storeTransactionRegisterHistory((object)[
            'action' => $request->payment_type.'|'.$request->billing_type,
            'till' => $request->till,
            'extra_amount' =>  0.0,
            'total_amount' => $request->payment,
            'current_user' => app('user')->id,
            'payment_id' => $payment->id,
            'transaction_register_id' => app('register')->id
        ]);

        switch ($request->payment_method){
            case 'cash':
                $cash =  Cash::create([
                    'payment_amount' => $request->cash ?? 0.0,
                    'max_cash' => $request->cash ?? 0.0,
                    'till' => $request->till
                ]);
                $payment->cash()->sync($cash);
                break;

            case 'card':
                $cp =  Card::create([
                    'payment_amount' => $request->card ?? 0.0,
                ]);
                $payment->credit_point()->sync($cp);
                break;
            case 'account':
                $credit_account->decrement('balance', $request->account);
                break;
            case 'mix':
                if(!is_null($request->cash)){
                    $cash =  Cash::create([
                        'payment_amount' => $request->cash ?? 0.0,
                        'max_cash' => $request->cash ?? 0.0,
                        'till' => $request->till
                    ]);
                    $payment->cash()->sync($cash);
                }

                if(!is_null($request->card)){
                    $cp =  Card::create([
                        'payment_amount' => $request->card ?? 0.0,
                    ]);
                    $payment->credit_point()->sync($cp);
                }

                if(!is_null($request->account)){
                    $credit_account->decrement('balance', $request->account);
                }
                break;
        }

       return $payment->refresh();
    }

    public function getPayments($start, $end, $transactionRegisterId)
    {
        return $this->query()->whereHas('business_branch', function ($query){
            $query->where('id', '=', app('branch')?->id);
        })->where('transaction_register_id', '=', $transactionRegisterId)->when($start, function ($query) use($start, $end) {
            return $query->whereBetween('created_at' , [Carbon::parse($start)->toDateTimeString() , Carbon::parse($end)->toDateTimeString()]);
        })->get();
    }

}
