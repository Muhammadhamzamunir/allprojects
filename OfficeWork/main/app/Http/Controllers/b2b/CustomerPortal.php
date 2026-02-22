<?php

namespace App\Http\Controllers\b2b;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkRequestRequest;
use App\Http\Services\Database\InvoiceService;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\WorkRequestService;
use App\Models\Admin\Invoice;
use App\Traits\StoreRequestTrait;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerPortal extends Controller
{

    /**
     * @return View
     */
    public function tracker():View
    {
        $tickets = TicketService::build()->getCustomerTickets(Auth::guard('customer')->user()->id);
        return view('b2b.pages.tracker')->with(['tickets' => $tickets]);
    }

    public function store(Request $request): ?JsonResponse
    {
        return WorkRequestService::build()->store($request);
    }

    public function searchTickets(Request $request)
    {
        $tickets = TicketService::build()->search($request);
        $transformedTickets = $tickets->getCollection()->map(function ($ticket) {
            // Transform or access your $ticket object here
            $payments = $ticket->payment;
            $payments_total = $payments->sum('payment_amount');
            $quote_total = $ticket->quote->last()?->quoteItems->sum('subtotal') ?? 0;
            $balance = is_null($payments) ? $quote_total : ($quote_total - $payments_total);

            return [
                'uid' => $ticket->uid,
                'status' => $ticket->status,
                'sub_status' => $ticket->sub_status,
                'order_type' => $ticket->order_type,
                'phase_status' => $ticket->{$ticket->sub_status}->last()?->status,
                'phase_url' => phase_url($ticket),
                'payment' => $payments,
                'end_user' =>  $ticket->end_user->last(),
                'fault_item' => $ticket->fault_item->last(),
                'checkin' => $ticket->checkin->last(),
                'checkout' => $ticket->checkout->last(),
                'total' => $quote_total,
                'balance' => $balance,
                'delivery_status' => delivery_status($ticket),
                'updated_at' => Carbon::parse($ticket->updated_at)->diffForHumans(),
            ];
        });
        $tickets->setCollection($transformedTickets);
        return response()->json($tickets);
    }
    /**
     * @return Application|Factory|View
     */
    public function invoices(): View|Factory|Application
    {
        $invoices = InvoiceService::build()->getCustomerInvoices(Auth::guard('customer')->user()->id);
        return view('b2b.pages.invoices')->with(['invoices' => $invoices]);
    }

    /**
     * @param Invoice $invoice
     * @return Application|Factory|View
     */
    public function previewPdf(Invoice $invoice): View|Factory|Application
    {
        return view('b2b.pages.invoice_preview')->with([
            'invoice' => $invoice
        ]);
    }

    /**
     * @return Application|Factory|View
     */
    public function workRequest(): View|Factory|Application
    {
        return view('b2b.pages.request');
    }


}
