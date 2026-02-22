<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CheckoutStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Enums\InvoiceTypeEnum;
use App\Enums\TicketPhaseStatusEnum;
use App\Enums\TicketStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\CheckoutService;
use App\Http\Services\Database\InvoiceService;
use App\Http\Services\Database\NoteService;
use App\Http\Services\Database\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckOutController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        DB::transaction(function () use ($request, &$ticket, &$invoice){
            $ticket = TicketService::query()->find($request->ticket_id);
            $payments = $ticket->payment;
            $payments_total = $payments->sum('payment_amount');
            $quote =  $ticket->quote->first();
            $quote_total = $quote?->quoteItems->sum('subtotal');
            $balance = $payments->isEmpty() ? $quote_total : ($quote_total - $payments_total);

            if($request->save_next_action == 'invoice'){
                $invoice = $ticket->invoice->last();
                $status = is_null($invoice) ?  InvoiceStatusEnum::DRAFT->value : InvoiceStatusEnum::PAID->value;

                $invoice = InvoiceService::build()->updateOrCreate([
                    'status' => $status,
                    'type' => InvoiceTypeEnum::REPAIR_TICKET->value,
                    'invoice_amount' => $balance,
                ], $invoice);
                $ticket->invoice()->sync($invoice);


                if($invoice->wasRecentlyCreated) {
                    $ticket->update([
                        'sub_status' => TicketPhaseStatusEnum::INVOICE->value,
                    ]);
                    $work_order = $ticket?->work_order()->first();
                    $data = ["type" => 'work order note', "metadata" => $work_order->note];
                    $note = NoteService::build()->createNote($data);
                    $ticket->notes()->attach($note->id);
                }

            }
            if($request->save_next_action == 'none'){
                $invoice = $ticket->invoice->last();
                if(!is_null($invoice)){
                    $invoice = InvoiceService::build()->updateOrCreate([
                        'status' =>  InvoiceStatusEnum::PAID->value,
                        'type' => InvoiceTypeEnum::REPAIR_TICKET->value,
                        'invoice_amount' => $balance,
                    ], $invoice);
                }
            }

            $status = match ($request->delivery) {
                CheckoutStatusEnum::PICKUP->value => CheckoutStatusEnum::READY_FOR_PICKUP->value,
                CheckoutStatusEnum::SHIPPING->value => CheckoutStatusEnum::READY_FOR_SHIPPING->value,
                CheckoutStatusEnum::READY_FOR_PICKUP->value => CheckoutStatusEnum::PICKED_UP->value,
                CheckoutStatusEnum::READY_FOR_SHIPPING->value => CheckoutStatusEnum::SHIPPED->value,
                default => 'none'
            };
            $request->delivery = $status;
            $checkout = $ticket->checkout->first();
            $checkout =  CheckoutService::build()->updateOrCreate($request->merge(['checkout_id' => $checkout?->id]));
            $ticket->checkout()->sync($checkout);
            Helper::Log($ticket, 'Checkout', 'info', Auth::user()->full_name . ' completed Checkout', 'tools');
            Helper::updatePhaseStatus($checkout, 'completed');
            Helper::updatePhaseStatus($ticket, TicketStatusEnum::CLOSED->value);
            // Helper::broadcastTicketStatus($ticket);
        });

        return response()->json(['data' => $ticket]);
    }
}
