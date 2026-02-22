<?php

namespace App\Http\Services\Database;

use App\Enums\CheckoutStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Enums\TicketStatusEnum;
use App\Facades\Helper;
use App\Models\Admin\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class InvoiceService
{
    public static int $COUNT = 10;

    /**
     * @return Invoice
     */
    public static function query(): Invoice
    {
        return new Invoice();
    }

    /**
     * @return InvoiceService
     */
    public static function build(): InvoiceService
    {
        return new self();
    }

    /**
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function getInvoices(): mixed
    {
        return $this->query()->currentBranch()->byTicketStatus(TicketStatusEnum::OPEN->value)->orderBy('updated_at', 'desc')->get();
    }

    public function getCustomerInvoices($customer_id){
        return $this->query()->whereHas('sale', function ($query) use ($customer_id){
            $query->where('customer_id', '=', $customer_id);
        })->get();
    }

    /**
     * @return mixed
     */
    public function updateOrCreate($data, $invoice): mixed
    {
        DB::transaction(function() use (&$invoice, $data)  {
            $invoice = $this->query()->updateOrCreate(['id' => $invoice?->id], $data);
        });
        return $invoice->refresh();
    }

//    /**
//     * @param $invoice_id
//     * @return mixed
//     */
//    public function store($invoice_id): mixed
//    {
//        DB::transaction(function() use (&$invoice, $invoice_id)  {
//            $invoice = Invoice::updateOrCreate(['id' => $invoice_id],
//                [
//                    'business_branch_id' => session()->get('business_branch')->id
//                ]
//            );
//        });
//        return $invoice->refresh();
//    }

    public function search($request):LengthAwarePaginator
    {
        $query = $this->query()->when($request->filled('keyword'), fn($query) =>
            $query->where('uid', 'like', '%'.$request->input('keyword').'%')->orWhereHas('sale', function ($query) use ($request){
                $query->whereHas('customer', function ($query) use ($request){
                    $query->where('first_name', 'like', '%'.$request->input('keyword').'%')
                        ->orWhere('last_name', 'like', '%'.$request->input('keyword').'%')
                        ->orWhere('phone', 'like', '%'.$request->input('keyword').'%')
                        ->orWhere('email', 'like', '%'.$request->input('keyword').'%');
                });
            })->orWhereHas('ticket', function ($query) use ($request){
                $query->where('uid', 'like', '%'.$request->input('keyword').'%');
            })
        )->latest();

       return  $query->with(['ticket.customer', 'ticket.payment', 'sale.customer', 'sale.payment'])->paginate(self::$COUNT);
    }


    public function store(Request $request)
    {
        $next_action = $request->save_next_action;
        $status = $request->status;
        $column_to_update = [];
        switch ($next_action){
            case 'send-to-customer':
                $status = InvoiceStatusEnum::AWAITING_PAYMENT->value;
                $column_to_update = ['sent_at' => Carbon::now()];

                break;
            case 'paid':
                $status = InvoiceStatusEnum::PAID;
                $column_to_update = ['paid_at' => Carbon::now()];
                break;

        }
        $invoice = InvoiceService::query()->updateOrCreate(['id'  => $request->invoice_id], [
                'status' => $status,
                'net_payment' => $request->net_payment,
                'due_date' => $request->due_date,
                'note' => $request->internal_note,
            ]+$column_to_update);

        $ticket = $invoice->ticket->first();
        Helper::changeLastUpdated($ticket);

        switch ($next_action){
            case 'send-to-customer':
                Helper::Log($ticket, 'Invoice Sent to Customer', 'secondary', Auth::user()->full_name . ' created Invoice', 'tools');
                break;
            case 'paid':
                Helper::Log($ticket, 'Invoice Paid', 'secondary', Auth::user()->full_name . ' created Invoice', 'tools');
                break;
        }

        $quote = QuoteService::build()->syncQuote($request, $ticket);

        $customer = $ticket?->customer->first();
        $status = match ($request->delivery) {
            CheckoutStatusEnum::PICKUP->value => CheckoutStatusEnum::READY_FOR_PICKUP->value,
            CheckoutStatusEnum::SHIPPING->value => CheckoutStatusEnum::READY_FOR_SHIPPING->value,
            default => 'none'
        };
        $request->delivery_status = $status;
        $checkout = $ticket->checkout->first();
        $checkout =  CheckoutService::build()->updateOrCreate($request->merge(['checkout_id' => $checkout?->id]));
        $ticket->checkout()->sync($checkout);
        if (in_array($next_action, ['payment', 'checkout'])) {
            return response()->json([
                    'ticket_id' => $ticket->id,
                    'customer' => $customer,
                    'checkin_id' => $ticket->checkin->first()?->id,
                    'total' => $quote->total ?? 0,
                    'subtotal' => $quote->subtotal ?? 0,
                    'discount' => $quote->total_discount ?? 0.0,
                    'tax' => $quote->total_tax ?? 0.0,
                ] + Helper::getTicketPaymentsInfo($ticket, $quote));
        }
    }

}
