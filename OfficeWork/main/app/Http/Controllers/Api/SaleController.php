<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Sale\StoreSaleRequest;
use App\Http\Resources\Api\PaymentResource;
use App\Http\Resources\Api\SaleResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\InvoiceService;
use App\Http\Services\Api\QuoteService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Services\Core\EventService;
use App\Http\Services\Database\PaymentService;
use App\Http\Services\Database\SaleService;
use App\Models\Admin\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
       $sales = SaleService::getAll($request);
        $preferences =  UserTablePreferenceService::get('sales');
       return SaleResource::collection($sales)->additional([
           'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
       ]);
    }


    /**
     * @param Request $request
     * @return SaleResource
     */
    public function store(StoreSaleRequest $request): SaleResource
    {
        DB::transaction(function() use ($request, &$sale)  {
            $data = $request->validated();
            $sale = SaleService::query()->create($data);
            $client = $sale->lead?->client;
          

            // if('refund' === $request->input('billing_type')){
            //     $quote = QuoteService::query()->refund($request, $sale);
            //     $sale->quote()->save($quote);
            //     $payment = PaymentService::build()->createPayment(
            //         $request->merge([
            //             'payment_status' => PaymentStatusEnum::PAID->value,
            //             'payment_type' => 'regular',
            //             'billing_type' => 'refund',
            //             'action' => 'refund',
            //             'note' => json_encode([
            //               'reference' => $sale->uid,
            //               'description' => 'Refund of Sale',
            //             ])
            //         ]), $customer?->id
            //     );
            //     $payment->update(['sale_id' => $sale->id]);
            //     $income = $payment->payment_amount;
            //     $balance = 0;
            //     Helper::Transaction($payment, $income, 0, $balance, [
            //         'type' => 'sale' ,
            //         'payment_method' => $payment->payment_method,
            //         'action' => $sale->uid,
            //         'description' => 'Refund of Sale',
            //     ]);
            //     return SaleResource::make($sale);
            // }

           if(data_get($data, 'status') === 'closed'){

            $payment_data = $data + [
                'sale_id' => $sale->id,
                'payment_status' => PaymentStatusEnum::PAID->value,
                'payment_type' => 'regular',
                'billing_type' => 'charge',
                'action' => 'charge',
                'note' => json_encode([
                    'reference' => $sale->uid,
                    'description' => 'Revenue from Sales and Orders',
                ])
            ];

               $payment = PaymentService::build()->createPayment($payment_data, $client?->id);

               $balance = 0;
               $income = $payment->payment_amount;
               if(!is_null($client) && data_get($data, 'pay_later')){
                   $client->clientable->balances()->create([
                       'amount' => data_get($data, 'payment'),
                       'referenceable_id' => $sale->id,
                       'referenceable_type' => get_class($sale),
                   ]);
                   $balance = data_get($data, 'payment');
                   $income = 0;
               }

               Helper::Transaction($payment, $income, 0, $balance, [
                   'type' => 'sale' ,
                   'payment_method' => $payment->payment_method,
                   'action' => $sale->uid,
                   'description' => 'Revenue from Sales and Orders',
               ]);

               EventService::dispatch('sale', 'status_changed_to', [
                   'recipient' => $client?->clientable?->email ?? null,
                   'status' => $sale->status->name,
                   'business' => business(),
                   'entity' => $sale,
                   'client' => $client,
                   'quote' => $sale->quote,
               ]);

               EventService::payExceptionalCommissionsForEntity($sale);
           }

        });

        return SaleResource::make($sale);
    }


    /**
     * @param Sale $sale
     * @return SaleResource
     */
    public function show(Sale $sale): SaleResource
    {
        return SaleResource::make($sale);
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
}
