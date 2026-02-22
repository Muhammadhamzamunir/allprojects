<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Models\Admin\Billing;
use App\Models\Admin\CreditAccountHistory;
use App\Http\Services\Database\{BillingService,
    CreditAccountHistoryService,
    CreditAccountService,
    InvoiceService,
    PaymentService,
    QuoteService,
    StoreCreditService,
    TicketService};
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        DB::transaction(function () use ($request, &$ticket, &$payment){
            $ticket = TicketService::build()->createTicket('checkin', $request);

            $customer = $ticket->customer->first();
            $payment = PaymentService::build()->storePayment($request->merge([ 'payment_type' => 'repair ticket '.$request->billing_type]), $customer->credit_account);
            $ticket->payment()->attach($payment);
            $invoice = $ticket->invoice->last();
            if(!is_null($invoice)){
                Helper::updatePhaseStatus($invoice, InvoiceStatusEnum::PAID->value);
            }
            if("true" === $request->apply_deposit){
                $deposit = $ticket?->payment()->get()->where(function ($payment){
                    return $payment->billing_type === 'deposit';
                })->last();
                if(!is_null($deposit)){
                    $deposit->update([
                        'applied' => true
                    ]);
                }
            }

            $payment_amount = $payment->payment_amount;
            $credits = (float)$payment_amount*0.02;

            $customer->update([
                'lead' => false,
                'store_credits' =>  $customer->store_credits ? $credits : 0
            ]);

//            if(in_array($request->billing_type, ["deposit", "refund"])){
//                $credit_account = $customer?->credit_account;
//                CreditAccountService::build()->depositOrRefund($credit_account, (object)[
//                    'action' => $request->billing_type,
//                    'transaction_amount' => $request->payment,
//                    'credit_account_id' => $credit_account->id,
//                    'invoice_id' => null,
//                ]);
//            }
//            if ($ticket->checkout->first()){
//                if ($ticket->work_order->first()?->status == 'completed'){
//                    Helper::updatePhaseStatus($ticket, 'closed');
//                }
//            }
        });

        return response()->json([
            'data' => $ticket,
        ] + Helper::getTicketPaymentsInfo($ticket));
    }
}
