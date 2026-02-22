<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\WorkRequestService;
use App\Models\Admin\Customer;
use App\Models\Admin\Ticket;
use App\View\Components\Admin\Customers\CustomerHistory;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class TicketController extends Controller
{

    /**
     * @param Request $request
     * @return Application|Factory|View
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function index(Request $request): Factory|View|Application
    {
        $tickets_data = TicketService::build()->getTicketsData($request);
        return view('dashboard.pages.tickets._all')->with($tickets_data + [
            'start' => $request->has('start') ? $request->start : session()->get('business_branch')->created_at->toDateTimeString(),
            'end' => $request->has('end') ? $request->end : Carbon::now()->toDateTimeString(),
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function ticketsByDate(Request $request): JsonResponse
    {
        return response()->json(TicketService::build()->getTicketsData($request));
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): Factory|View|Application
    {
        return view('dashboard.pages.tickets.add');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function search(Request $request): JsonResponse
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
                'customer' =>  $ticket->customer->last(),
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
     * @param Customer $customer
     * @return JsonResponse
     */
    public function ticketsByCustomer($customer): JsonResponse
    {
        $tickets = TicketService::build()->getCustomerHistory($customer);

        return response()->json(['data' => $tickets]);
    }
}
