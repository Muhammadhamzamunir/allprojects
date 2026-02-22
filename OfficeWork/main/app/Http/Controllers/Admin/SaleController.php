<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InvoiceStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\SaleStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\InvoiceService;
use App\Http\Services\Database\PaymentService;
use App\Http\Services\Database\QuoteService;
use App\Http\Services\Database\SaleService;
use App\Http\Services\Database\TransactionRegisterService;
use App\Models\Admin\Card;
use App\Models\Admin\Cash;
use App\Models\Admin\CreditPoint;
use App\Models\Admin\Invoice;
use App\Models\Admin\Payment;
use App\Models\Admin\Sale;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class SaleController extends Controller
{

    /**
     * @return Application|Factory|View
     */
    public function index(): View|Factory|Application
    {
        $sales = SaleService::query()->getAll();
        return view('dashboard.pages.sale._all')->with(['sales' => $sales]);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): View|Factory|Application
    {
        return view('dashboard.pages.sale.add');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $sale = null;

        DB::transaction(function () use ($request, &$sale) {
            $this->handleSaleBasedOnStatus($request, $sale);
        });

        return response()->json(['data' => $sale]);
    }

    /**
     * @param Request $request
     * @param $sale
     * @return void
     */
    private function handleSaleBasedOnStatus(Request $request, &$sale): void
    {
        if ($request->status == SaleStatusEnum::ON_HOLD->value) {
            $sale = $this->handleOnHoldStatus($request);
        } else {
            $request->merge(['status' => SaleStatusEnum::COMPLETED->value]);
            $this->handlePaymentAndSale($request, $sale);
        }
    }

    /**
     * @param Request $request
     * @return mixed
     */
    private function handleOnHoldStatus(Request $request): mixed
    {
        if (is_null($request->sale_id)) {
            $sale = $this->createSaleAndQuote($request);
        } else {
            $sale = $this->updateQuoteAndFetchSale($request);
        }

        return $sale;
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    private function createSaleAndQuote(Request $request): mixed
    {
        $sale = SaleService::query()->store($request->merge(['invoice_id' => null]));
        $quote = QuoteService::build()->storeQuote($request->merge(['sale_id' => $sale->id]));
        $sale->quote()->save($quote);

        return $sale;
    }

    /**
     * @param Request $request
     * @return mixed
     */
    private function updateQuoteAndFetchSale(Request $request): mixed
    {
        $sale = SaleService::query()->find($request->sale_id);
        QuoteService::build()->update($sale->quote, $request);
        return $sale;
    }

    /**
     * @param Request $request
     * @param $sale
     * @return void
     */
    private function handlePaymentAndSale(Request $request, &$sale): void
    {
        $payment = $this->processPayment($request);
        $sale = $this->createOrUpdateSaleAndInvoice($request, $payment);
        $this->updateInventoryAndPaymentStatus($sale, $payment);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    private function processPayment(Request $request): mixed
    {
        return PaymentService::build()->storePayment(
            $request->merge([
                'payment_type' => 'sale',
                'billing_type' => $request->billing_type
            ]),
            null
        );
    }

    /**
     * @param Request $request
     * @param $payment
     * @return mixed
     * @throws \Exception
     */
    private function createOrUpdateSaleAndInvoice(Request $request, $payment): mixed
    {
        if (is_null($request->sale_id)) {
            return $this->createSaleInvoiceAndQuote($request, $payment);
        } else {
            return $this->updateSaleInvoice($request, $payment);
        }
    }

    /**
     * @param $sale
     * @param Request $request
     * @return void
     */
    private function updateQuoteIfNecessary($sale, Request $request): void
    {
        if ($sale && $sale->quote) {
            QuoteService::build()->update($sale->quote, $request);
        }
    }

    private function updateInventoryAndPaymentStatus($sale, $payment)
    {
        if ($sale->quote) {
            $sale->quote->quoteItems->each(function ($item) use ($payment) {
                if(is_null($item->inventory_item)) return;
                QuoteService::build()->adjustInventoryQuantity($item->inventory_item, $item);
                $item->update(['paid' => ($payment->status === PaymentStatusEnum::PAID->value)]);
            });
        }
    }

    private function createSaleInvoiceAndQuote(Request $request, $payment)
    {
        // Store the new sale with the invoice ID
        $sale = SaleService::query()->store($request);

        $customer = $sale->customer;
        if(!is_null($customer)){
            $customer->update([ 'lead' => 0]);
        }
        // Store the quote associated with the sale
        $quote = QuoteService::build()->storeQuote($request->merge(['sale_id' => $sale->id]));
        $sale->quote()->save($quote);
        // Update the payment with the sale ID
        $payment->update(['sale_id' => $sale->id]);

        return $sale;
    }

    private function updateSaleInvoice(Request $request, $payment)
    {
        // Fetch the existing sale
        $sale = SaleService::query()->find($request->sale_id);

        if (!$sale) {
            // Optionally handle the case where the sale does not exist
            throw new \Exception("Sale not found.");
        }

        // Update or create the invoice associated with the sale
//        $invoice = Invoice::updateOrCreate(['id' => $sale->invoice?->id], [
//            'type' => 'sale',
//            'status' => InvoiceStatusEnum::PAID->value,
//            'invoice_amount' => $payment->payment_amount,
//            'business_branch_id' => app('branch')->id,
//        ]);

        // Update the sale with the new invoice ID and status
        $sale->update([
//            'invoice_id' => $invoice->id,
            'status' => $request->status,
        ]);

        // Update the payment with the sale ID
        $payment->update(['sale_id' => $sale->id]);

        $this->updateQuoteIfNecessary($sale, $request);


        return $sale;
    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Admin\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function edit(Sale $sale)
    {
        return view('dashboard.pages.sale.add')->with(['sale' => $sale]);
    }


    /**
     * @param Request $request
     * @param Sale $sale
     * @return void
     */
    public function update(Request $request, Sale $sale): void
    {
        DB::transaction(function () use($request, &$sale){
            $payment = PaymentService::build()->storePayment($request->merge(['payment_type' => 'sale', 'billing_type' => $request->billing_type]), null);
            $invoice = $sale->invoice->update([
                'type' => 'sale',
                    'status' => InvoiceStatusEnum::PAID->value,
                'invoice_amount' => $payment->payment_amount,
            ]);
            $sale = SaleService::query()->store($request->merge(['invoice_id' => $invoice->id, 'payment_id' => $payment->id]));
            $quote = QuoteService::build()->update($sale->quote, $request);

            if(isset($quote)){
                $quote->quoteItems->each(function($item){
                    QuoteService::build()->adjustInventoryQuantity($item->inventory_item, $item);
                    $item->update(['paid' => true]);
                });
            }
        });
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\Sale  $sale
     * @return \Illuminate\Http\Response
     */
    public function destroy(Sale $sale)
    {
        //
    }
}
