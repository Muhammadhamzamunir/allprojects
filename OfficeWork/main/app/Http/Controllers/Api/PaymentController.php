<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Payment\StorePaymentRequest;
use App\Http\Resources\Api\PaymentResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Resources\Api\WorkOrderResource;
use App\Http\Services\Api\BalanceService;
use App\Http\Services\Api\InvoiceService;
use App\Http\Services\Api\PaymentService;
use App\Http\Services\Api\QuoteService;
use App\Http\Services\Api\StatusService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Services\Api\WorkOrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PHPUnit\TextUI\Help;


class PaymentController extends Controller
{
    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $payments = PaymentService::getPayments($request);
        $preferences =  UserTablePreferenceService::get('payments');
        $response = [
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ];

        if ($request->input('stats')) {
            $response['stats'] = $payments['stats'] ?? [];
            $records = $payments['data'] ?? [];
        } else {
            $records = $payments;
        }

        return PaymentResource::collection($records)->additional($response);
    }

    public function store(StorePaymentRequest $request)
    {
        $data = $request->validated();
        DB::transaction(function () use ($data, &$workOrder) {
            $workOrder = WorkOrderService::build()->find(data_get($data, 'work_order_id'));

            $refunded = false;
            $billing_type = data_get($data, 'billing_type');
            if($billing_type === 'refund'){
                $refunded = true;

                $quote = QuoteService::query()->refund($data, $workOrder);
                $workOrder->quote()->save($quote);
            }
            $data = $data + [
                    'payment_status' => PaymentStatusEnum::PAID->value,
                    'payment_type' => 'regular',
                    'billing_type' => $billing_type,
                    'action' => $billing_type,
                    'work_order_id' => $workOrder?->id,
                    'note' => json_encode([
                        'reference' => $workOrder->uid,
                        'description' => $refunded ? 'Refund of Work Order' : 'Revenue from Sales and Orders' ,
                    ])
                ];

            $payment = \App\Http\Services\Database\PaymentService::build()->createPayment($data, $workOrder->lead->client->id);

            $description = $refunded ? 'refunded amount -$' : 'collected Payment $';
            Helper::Log($workOrder, 'log', [
                "created_by" => Auth::user(),
                "description" => $description . abs($payment->payment_amount),
                "label" => $billing_type,
                'color' => $refunded ? '#fef2f2' : ($billing_type === 'deposit' ? '#f0fdf4' : '#f9fafb'),
                'text_color' => $refunded ? '#b91c1c' : ($billing_type === 'deposit' ? '#15803d' : '#4b5563'),
                'ring_color' => $refunded ? 'red-600/10' : ($billing_type === 'deposit' ? 'green-600/20' : 'gray-500/10'),
            ]);
            $balance = 0;
            $income = $payment->payment_amount;
            if(data_get($data, 'pay_later')){
                $clientable = $workOrder->lead->client->clientable;
                $clientable->balances()->create([
                    'amount' => data_get($data, 'payment'),
                    'referenceable_id' => $workOrder->id,
                    'referenceable_type' => get_class($workOrder),
                ]);

                $balance = data_get($data, 'payment');
                $income = 0;
            }

            Helper::Transaction($payment, $income, 0, $balance, [
                'type' => 'work order' ,
                'payment_method' => $payment->payment_method,
                'action' => $workOrder->uid,
                'description' => $refunded ? 'Refund of Work Order' : 'Revenue from Sales and Orders',
            ]);

            if('deposit' === $billing_type){
                $fault_item = $workOrder->fault_item;
                if(!is_null($fault_item)){
                    $fault_item->is_pre_payment_paid = true;
                    $fault_item->save();
                }
            }

        });

        return response()->json(WOrkOrderResource::make($workOrder));
    }

    public function income(Request $request)
    {
        DB::transaction(function () use ($request, &$payment) {

            $defaultDescription = '';
            $reasons = collect(json_decode($request->items))->pluck('reason')->filter();
            $reasonList = $reasons->isNotEmpty() ? $reasons : collect([$defaultDescription]);

            $invoice = null;
            $note = null;
            if($request->reference_type === 'invoice'){
                $invoice = InvoiceService::build()->find($request->reference_id);
                $note = json_encode([
                    'description' => $reasonList->implode(', '),
                ]);
            }
            if($request->reference_type === 'customer'){
                $note = json_encode([
                    'reference' => $request->reference_no,
                    'description' => $reasonList->implode(', '),
                ]);
            }

            $payment = \App\Http\Services\Database\PaymentService::build()->createPayment(
                $request->merge([
                    'payment_status' => PaymentStatusEnum::PAID->value,
                    'payment_type' => 'adjustment',
                    'billing_type' => 'charge',
                    'action' => 'charge',
                    'inputValues' => [
                        $request->payment_method => $request->total,
                    ],
                    'note' => $note,
                    'invoice_id' => $invoice?->id,
                    'work_order_id' => $invoice?->work_order?->id ?? null,
                    'quote' => [ 'total' => $request->total],
                    'payment' => $request->total,
                    'user' => Auth::id()
                ]),
                $request->input('client.id')
            );

            if($invoice){
                Helper::Log($invoice?->work_order,  'log',[
                    "created_by" => Auth::user(),
                    "description" => 'paid invoice '.$invoice->uid.' of amount $'. $invoice->invoice_amount
                ]);
            }


            foreach ($request->balances as $reference){
                if($request->input('reference_type') === 'invoice'){
                    $model = InvoiceService::build()->find($reference);
                    if($model){
                        $statusId = StatusService::build()->whereHas('status_group', function ($query) {
                            $query->where('groupable_type', 'invoice')->where('name', 'paid');
                        })->first()?->id;
                        $model->status_id = $statusId;
                        $model->save();
                    }

                }else if ($request->input('reference_type') === 'customer'){
                    $model = BalanceService::build()->find($reference);
                    $model->paid = true;
                    $model->save();
                }
            }

            $balance = 0;
            if($reasonList->contains($defaultDescription)){
                $balance = $request->total;
            }

            Helper::Transaction($payment, $request->total, 0, -$balance, [
                'type' => 'adjustment' ,
                'payment_method' => $payment->payment_method,
                'action' => $request->reference_no,
                'description' => $reasonList->implode(', ')
            ]);
        });

        return PaymentResource::make($payment);
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }


    public function orderPayments(Request $request)
    {
        $data = $request->validate([
            'work_order_id' => 'nullable|exists:work_orders,id',
        ]);
        $workOrder = WorkOrderService::build()->find($data['work_order_id']);
        return PaymentResource::collection($workOrder->payments()->get());
    }
}
