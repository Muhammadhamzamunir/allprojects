<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CheckoutStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\CheckoutService;
use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\InvoiceService;
use App\Http\Services\Database\QuoteService;
use App\Http\Services\Database\WorkOrderService;
use App\Models\Admin\Invoice;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class InvoiceController extends Controller
{

    /**
     * @return Application|Factory|View
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function index(): Factory|View|Application
    {
        $invoices = InvoiceService::build()->getInvoices();
        return view('dashboard.pages.invoices._all')->with(['invoices' => $invoices]);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): Factory|View|Application
    {
       return view('dashboard.pages.invoices.create');
    }

    /**
     * @param Request $request
     * @return View
     */
    public function convert(Request $request): \Illuminate\Contracts\View\View
    {
        $workOrder = WorkOrderService::query()->find($request->workOrder);
        return view('dashboard.pages.invoices.convert')->with([
            'workOrder' => $workOrder
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function convertPdf(Request $request): JsonResponse
    {
        $request->validate([
            'customer_email' => 'required',
            'business_email' => 'required'
        ]);
        $customer =  CustomerService::query()->where('email', '=', $request->customer_email)->firstOrFail();
        $invoice = InvoiceService::build()->createInvoice($customer->id, $request->invoice_id);

        if ($request->has('work_order_id')){
            $workOrder = WorkOrderService::query()->find($request->work_order_id);
            $ticket = $workOrder->ticket->first();
            $ticket->invoice()->attach($invoice);
            $ticket->sub_status = 'invoice';
            $ticket->update();
            Helper::updatePhaseStatus($ticket->checkout->first(), 'completed');
            if($invoice->wasRecentlyCreated){
                Helper::Log($ticket, 'Invoice', 'info', '<b>'.Auth::user()->full_name.'</b> created Invoice', 'file-invoice-dollar');
            }
        }

        if($invoice->wasRecentlyCreated && isset($ticket)){
            Helper::updatePhaseStatus($ticket, 'closed');
        }

        if (!isset($ticket) && $request->quote){
           $quote = QuoteService::build()->storeQuote($request);
            $invoice->quote()->save($quote);
        }

        return response()->json(['data' => $invoice]);
    }

    /**
     * @param Invoice $invoice
     * @return Application|Factory|View
     */
    public function previewPdf(Invoice $invoice): View|Factory|Application
    {
        $ticket = $invoice->ticket->first();
        $quote_item = $ticket->quote->first();
        return view('dashboard.pages.invoices.print')->with([
            'invoice' => $invoice,
            'quote' => $quote_item,
            'ticket' => $ticket,
            ]+ Helper::getTicketPaymentsInfo($ticket, $quote_item) + Helper::getTicketDiscountTaxInfo($ticket, $quote_item));
    }


    /**
     * @param Request $request
     * @return JsonResponse|void
     */
    public function store(Request $request)
    {
        return InvoiceService::build()->store($request);
    }

    /**
     * @param Request $request
     * @param Invoice $invoice
     * @return Application|Factory|View
     */
    public function edit(Request $request, Invoice $invoice): Factory|View|Application
    {
        return view('dashboard.pages.invoices.edit')->with(['invoice' => $invoice, 'redirect' => $request->redirect]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
    {
        $data = InvoiceService::build()->search($request);
        return response()->json($data);
    }

    public function scan(Request $request)
    {

    }
}
