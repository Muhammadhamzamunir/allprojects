<?php

namespace App\Http\Services\Database;

use App\Enums\CheckoutStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Enums\InvoiceTypeEnum;
use App\Enums\TicketPhaseStatusEnum;
use App\Enums\TicketStatusEnum;
use App\Enums\WorkOrderStatusEnum;
use App\Facades\Helper;
use App\Models\Admin\Invoice;
use App\Models\Admin\Quote;
use App\Models\Admin\Ticket;
use App\Models\Admin\WorkOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class WorkOrderService
{
    /**
     * @return WorkOrder
     */
    public static function query(): WorkOrder
    {
        return new WorkOrder();
    }

    /**
     * @return WorkOrderService
     */
    public static function build(): WorkOrderService
    {
        return new self();
    }


    /**
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function getAllWorkOrders(): mixed
    {
        return $this->query()->currentBranch()->byTicketStatus(TicketStatusEnum::OPEN->value)->where([
            ['status','!=', 'converted']
        ])->with(['ticket', 'ticket.payment', 'ticket.customer', 'ticket.quote', 'ticket.quote.quoteItems'])->latest()->get();
    }


    /**
     * @param $request
     * @param $status
     * @return mixed
     */
    public function create($request, $status){
        DB::transaction(function() use (&$workOrder, $status, $request)  {
            $workOrder = WorkOrder::updateOrCreate(['id' => $request->work_order_id],
                [
                'is_completed' => isset($request->completed) ? 1 : 0,
                'status' => $status,
                'fault_item_id' =>  $request->fault_item_id ?? '',
                'customer_id' => $request->customer_id,
                'pre_checklist' => $request->pre_checklist ?? '',
                'post_checklist' => $request->post_checklist ?? '',
                'timer' => $request->timer ?? "00:00:00",
                'timer_status' => $request->timer_status ?? "idle",
                'leave_time' => $request->leave_time ?? null,
                'business_branch_id' => app('branch')->id
            ]);
        });
        return  $workOrder->refresh();
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Initialize references that will be filled within the transaction
        $workOrder = null;
        $ticket = null;
        $quote = null;
        $invoice = null;

        // Execute operations within a database transaction
        DB::transaction(function () use (&$workOrder, &$ticket, &$quote, &$invoice, $request) {
            $this->processTicketAndRelatedEntities($workOrder, $ticket, $quote, $invoice, $request);
            Helper::changeLastUpdated($ticket);
        });

        // Determine the next action and prepare the response accordingly
        return $this->prepareResponseBasedOnNextAction($request->save_next_action, $ticket, $quote, $invoice);
    }

    /**
     * @param $workOrder
     * @param $ticket
     * @param $quote
     * @param $invoice
     * @param Request $request
     * @return void
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected function processTicketAndRelatedEntities(&$workOrder, &$ticket, &$quote, &$invoice, Request $request): void
    {
        $status = $request->completed == "true" ? 'completed' : $request->status;
        $ticket = $this->createOrUpdateTicket($request);
        $workOrder = $this->createOrUpdateWorkOrder($ticket, $request, $status);
        $workOrder->update(['note' => $request->internal_note]);
        $this->handleFaultItemCreation($request, $ticket);
        $quote = QuoteService::build()->syncQuote($request, $ticket);

        if ($request->completed == "true") {
            QuoteService::build()->adjustInventoryAndQuoteAfterWorkOrder($quote);
            $status = match ($request->delivery) {
                CheckoutStatusEnum::PICKUP->value => CheckoutStatusEnum::READY_FOR_PICKUP->value,
                CheckoutStatusEnum::SHIPPING->value => CheckoutStatusEnum::READY_FOR_SHIPPING->value,
                default => 'none'
            };
            $request->delivery = $status;
            $checkout = $ticket->checkout->first();
            $checkout =  CheckoutService::build()->updateOrCreate($request->merge(['checkout_id' => $checkout?->id]));
            $ticket->checkout()->sync($checkout);
            Helper::Log($ticket, 'Wok Order Completed', 'success', Auth::user()->full_name . ' created Invoice', 'tools');
        }

        if ($this->shouldCreateOrUpdateInvoice($request)) {
            $invoice = $this->createOrUpdateInvoice($ticket, $request);
            $ticket->update([
                'sub_status' => TicketPhaseStatusEnum::INVOICE->value,
            ]);
            $this->todosForNextPhase($workOrder, $ticket);
        }

        // Additional processing like syncing teams and notes can go here
        $this->syncTicketTeamsAndNotes($ticket, $request);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected function createOrUpdateTicket(Request $request): mixed
    {
        $ticket = TicketService::build()->createTicket('work_order', $request);
        $faultItem = FaultItemService::build()->updateOrCreateFaultItem($request);
        $ticket->fault_item()->sync($faultItem);
        return $ticket;
    }

    protected function handleFaultItemCreation(Request $request, &$ticket): void
    {
        if (!is_null($request->item_description)) {
            $faultItem = FaultItemService::build()->updateOrCreateFaultItem($request);
            $ticket->fault_item()->sync($faultItem);
        }
    }

    /**
     * @param Ticket $ticket
     * @param Request $request
     * @param string $status
     * @return WorkOrder
     */
    protected function createOrUpdateWorkOrder(Ticket $ticket, Request $request, string $status): WorkOrder
    {
        $workOrder = WorkOrderService::build()->create($request->merge([
            'work_order_id' => $ticket->work_order?->first()?->id
        ]), $status);
        $ticket->work_order()->sync($workOrder->id);
        return $workOrder;
    }

    /**
     * @param Request $request
     * @return bool
     */
    protected function shouldCreateOrUpdateInvoice(Request $request): bool
    {
        return in_array($request->save_next_action, ['create-invoice']);
    }

    /**
     * @param Ticket $ticket
     * @param Request $request
     * @return Invoice|null
     */
    protected function createOrUpdateInvoice(Ticket $ticket, Request $request): ?Invoice
    {
        if (!$this->shouldCreateOrUpdateInvoice($request)) {
            return null;
        }

        $payments = $ticket->payment;
        $payments_total = $payments->sum('payment_amount');
        $quote =  $ticket->quote->first();
        $quote_total = $quote?->quoteItems->sum('subtotal') ?? 0.0;
        $balance = $payments->isEmpty() ? $quote_total : ($quote_total - $payments_total);
        $invoice = $ticket->invoice->last();
        $invoice = InvoiceService::build()->updateOrCreate([
            'status' => InvoiceStatusEnum::DRAFT->value,
            'type' => InvoiceTypeEnum::REPAIR_TICKET->value,
            'invoice_amount' => $balance,
        ], $invoice);
        $ticket->invoice()->sync($invoice);

        if ($invoice->wasRecentlyCreated) {
            Helper::Log($ticket, 'Invoice Created', 'secondary', Auth::user()->full_name . ' created Invoice', 'tools');
        }

        return $invoice;
    }

    /**
     * @param $work_order
     * @param $ticket
     * @return void
     */
    public function todosForNextPhase($work_order, $ticket): void
    {
        if(!is_null($work_order->note) && $work_order->note !== ""){
            $data = ["type" => 'work order note', "metadata" => $work_order->note];
            $note = NoteService::build()->createNote($data);
            $ticket->notes()->attach($note->id);
        }
        Helper::updatePhaseStatus($work_order, WorkOrderStatusEnum::CONVERTED->value);
    }

    /**
     * @param Ticket $ticket
     * @param Request $request
     * @return void
     */
    protected function syncTicketTeamsAndNotes(Ticket $ticket, Request $request): void
    {
        TicketTeamService::build()->syncTicketTeam($request->technician, $ticket);
        NoteService::build()->syncNotesAttachments($request->merge(['attachment_type' => 'work_order_attachment']), $ticket);
        // Add any other syncing logic here
    }

    /**
     * @param string $nextAction
     * @param $ticket
     * @param $quote
     * @return JsonResponse
     */
    protected function prepareResponseBasedOnNextAction(string $nextAction, $ticket, $quote, $invoice): JsonResponse
    {
        if (in_array($nextAction, ['payment', 'checkout'])) {
            // Prepare and return the response for payment action
            return $this->preparePaymentResponse($ticket, $quote);
        }
        // Default response preparation
        return response()->json(['data' => $ticket->work_order->last(), 'ticket' => $ticket, 'invoice' => $invoice]);
    }

    /**
     * @param Ticket $ticket
     * @param Quote|null $quote
     * @return JsonResponse
     */
    protected function preparePaymentResponse(Ticket $ticket, ?Quote $quote): JsonResponse
    {
        $customer = $ticket->customer->first();
        // Initialize default values for the response
        $response = [
            'ticket_id' => $ticket->id,
            'checkin_id' => optional($ticket->checkin->first())->id,
            'customer' => $customer,
            'credit_balance' => $customer?->credit_account?->balance ?? 0.0,
            'total' => 0,
            'subtotal' => 0,
            'discount' => 0.0,
            'tax' => 0.0,
        ];

        // If a quote is available, add its details to the response
        if ($quote) {
            $response['total'] = $quote->total ?? 0;
            $response['subtotal'] = $quote->subtotal ?? 0;
            $response['discount'] = $quote->total_discount ?? 0.0;
            $response['tax'] = $quote->total_tax ?? 0.0;
        }
        // Get additional payment-related information and merge it with the response
        $paymentInfo = Helper::getTicketPaymentsInfo($ticket, $quote) + Helper::getTicketDiscountTaxInfo($ticket, $quote);
        $response = array_merge($response, $paymentInfo);

        return response()->json($response);
    }



    /**
     * @param $status
     * @return mixed
     */
    public function createEmpty($status): mixed
    {
        DB::transaction(function() use (&$workOrder, $status)  {
            $workOrder = WorkOrder::create(
                [
                    'is_completed' => 0,
                    'status' => $status,
                    'business_branch_id' => session()->get('business_branch')->id
                ]);
        });
        return  $workOrder->refresh();
    }

    /**
     * @param $item
     * @return void
     */
    public function resolveWaitingForParts($item): void
    {
        $item->quote_item->each(function ($quoteItem) {
            $quoteItem->quote->ticket->each(function ($ticket) {
                // Use early return to reduce nesting and improve readability
                if ($ticket->sub_status !== TicketPhaseStatusEnum::WORK_ORDER->value) {
                    return;
                }

                // Directly proceed with the first work order without further iteration
                $workOrder = $ticket->work_order->first();
                if (!$workOrder || $workOrder->status !== WorkOrderStatusEnum::WAITING_FOR_PARTS->value) {
                    return;
                }

                // Update the phase status only if conditions are met, without additional nesting
                Helper::updatePhaseStatus($workOrder, TicketPhaseStatusEnum::READY->value);
            });
        });
    }
}
