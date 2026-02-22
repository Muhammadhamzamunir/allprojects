<?php

namespace App\Http\Services\Database;

use App\Enums\CheckinStatusEnum;
use App\Events\Enums\CustomerQuoteStatusEnum;
use App\Enums\TicketPhaseStatusEnum;
use App\Facades\Helper;
use App\Models\Admin\Business;
use App\Models\Admin\Checkin;
use App\Models\Admin\Note;
use App\Models\Admin\WorkRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class CheckinService
{
    /**
     * @return Checkin
     */
    public static function query(): Checkin
    {
        return new Checkin();
    }

    /**
     * @return CheckinService
     */
    public static function build(): CheckinService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public function getAllCheckins(): mixed
    {
        return $this->query()->where([
            ['business_branch_id', app('branch')->id],
            ['status','!=', 'converted']
        ])->orderBy('updated_at', 'desc')->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function updateOrCreate($request): mixed
    {
        DB::transaction(function() use ($request, &$checkin)  {
            $checkin = Checkin::updateOrCreate($request->only(['id']),
            $request->only(['checkin_type', 'status', 'checkin_only', 'checklist', 'note'])+['business_branch_id' => app('branch')->id]);
        });
        return $checkin->refresh();
    }

    /**
     * @param  Request $request
     * @return JsonResponse|Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
        ]);
        // Initialize variables to avoid undefined variable errors
        $ticket = null;
        $customer = null;
        $checkin = null;
        $customerQuote = null;
        $diagnostics = null;
        $workOrder = null;
        $quote = null;
        $nextAction = $request->save_next_action;

        DB::transaction(function () use ($request, $nextAction, &$ticket, &$customer, &$checkin, &$customerQuote, &$quote, &$diagnostics, &$workOrder) {
            $this->handleTicketCreationAndUpdate($request, $ticket, $nextAction);

            // Return early if ticket is not to be processed further
            if ($this->isTicketProcessingNotRequired($ticket)) {
                return false;
            }

            $this->handleFaultItemCreation($request, $ticket);
            $this->handleCheckoutCreationAndUpdate($request, $ticket);
            $this->handleCheckinCreationAndUpdate($request, $checkin, $ticket);
            $this->handleCustomerAssociation($request, $customer, $ticket);
            $this->handleQuoteSync($request, $ticket, $quote);
            $this->handleDiagnosticsCreationAndUpdate($request, $nextAction, $diagnostics, $ticket);
            $this->handleWorkOrderCreationAndUpdate($request, $nextAction, $checkin, $workOrder, $quote, $ticket);
            $this->handleCustomerQuoteCreationAndUpdate($request, $nextAction, $checkin, $customerQuote, $ticket);
            $this->convertTicketToNextPhaseIfNeeded($nextAction, $ticket);
            $this->todosForNextPhase($nextAction, $checkin, $ticket);

            // Additional operations like syncing ticket team and notes attachments
            $this->syncAdditionalTicketDetails($request, $ticket);

            Helper::changeLastUpdated($ticket);
        });

        // Response handling for 'payment' action
        if ($nextAction === 'payment') {
            return $this->handlePaymentActionResponse($ticket, $checkin, $customer, $quote);
        }

        // Default response
        return response()->json([
            'ticket' => $ticket,
            'checkin' => $checkin,
            'quote' => $customerQuote,
            'diagnostics' => $diagnostics,
            'workOrder' => $workOrder,
        ]);
    }

    /**
     * @param Request $request
     * @param $ticket
     * @param $nextAction
     * @return void
     */
    protected function handleTicketCreationAndUpdate(Request $request, &$ticket, $nextAction): void
    {
        $ticket = TicketService::build()->createTicket('checkin', $request);
    }

    /**
     * @param $ticket
     * @return bool
     */
    protected function isTicketProcessingNotRequired($ticket): bool
    {
        return ($ticket->checkin->first()?->status == CheckinStatusEnum::CONVERTED->value);
    }

    /**
     * @param Request $request
     * @param $ticket
     * @return void
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected function handleFaultItemCreation(Request $request, &$ticket): void
    {
        if (!is_null($request->item_description)) {
            $faultItem = FaultItemService::build()->updateOrCreateFaultItem($request);
            $ticket->fault_item()->sync($faultItem);
        }
    }

    /**
     * @param Request $request
     * @param $ticket
     * @return void
     */
    protected function handleCheckoutCreationAndUpdate(Request $request, &$ticket): void
    {
        $request->delivery_status = $request->delivery;
        $checkout = CheckoutService::build()->updateOrCreate($request);
        $checkout->ticket()->sync($ticket->id);
    }

    /**
     * @param Request $request
     * @param $checkin
     * @param $ticket
     * @return void
     */
    protected function handleCheckinCreationAndUpdate(Request $request, &$checkin, &$ticket): void
    {
        $status = $this->determineCheckinStatus($request, $ticket);
        $checkin = CheckinService::build()->updateOrCreate($request->merge([
            'id' => $request->checkin_id,
            'status' => $status,
            'note' => $request->internal_note
        ]));
        $ticket->checkin()->sync($checkin);
        if ($checkin->wasRecentlyCreated) {
            Helper::Log($ticket, 'Checkin Started', 'info', Auth::user()->full_name . ' created Checkin', 'tools');
            $ticket->sub_status = 'checkin';
            $ticket->update();
        }
    }

    /**
     * @param Request $request
     * @return string
     */
    protected function determineCheckinStatus(Request $request, $ticket): string
    {
        // Default status
        $status = CheckinStatusEnum::COMPLETED->value;

        // If an item description is provided, set status to PENDING
        if (is_null($request->item_description)) {
            $status = CheckinStatusEnum::PENDING->value;
        }

        if (in_array($request->status, [CheckinStatusEnum::REQUIRE_DIAGNOSTICS->value])){
            if($request->completed == "true"){
                return $status;
            }
            return $request->status;
        }
        // If diagnostic information exists, set status to REQUIRE_DIAGNOSTICS
        if ($request->has('require_diagnostics')) {
            Helper::Log($ticket, 'Checkin Requires Diagnostics', 'info', Auth::user()->full_name . ' moved Item for Diagnostics', 'tools');
            return CheckinStatusEnum::REQUIRE_DIAGNOSTICS->value;
        }

        return $status;
    }

    /**
     * @param Request $request
     * @param $customer
     * @param $ticket
     * @return void
     */
    protected function handleCustomerAssociation(Request $request, &$customer, &$ticket): void
    {
        $customer = CustomerService::query()->find($request->customer_id);
        $ticket->customer()->sync($customer->id);
    }

    /**
     * @param Request $request
     * @param $ticket
     * @param $quote
     * @return void
     */
    protected function handleQuoteSync(Request $request, &$ticket, &$quote): void
    {
        $quote = QuoteService::build()->syncQuote($request, $ticket);
    }

    protected function handleDiagnosticsCreationAndUpdate(Request $request, $nextAction, &$diagnostics, &$ticket): void
    {
        // Decode the pre-checklist JSON from the request and filter for diagnostic information
        if ($nextAction == 'start-diagnostics'){
            $diagnostics = DiagnosticService::build()->createAssessment($request);
            if($diagnostics->wasRecentlyCreated){
                Helper::Log($ticket, 'Diagnostics Started', 'info', Auth::user()->full_name . ' moved Item for Diagnostics', 'tools');
            }
            $ticket->diagnostics()->sync($diagnostics->id);
            Helper::updatePhaseStatus($diagnostics, 'ready');
            $ticket->update([
                'sub_status' => 'diagnostics',
            ]);
        }
    }

    /**
     * @param Request $request
     * @param $nextAction
     * @param $workOrder
     * @param $quote
     * @param $ticket
     * @return void
     */
    protected function handleWorkOrderCreationAndUpdate(Request $request, $nextAction, $checkin, &$workOrder, $quote, &$ticket): void
    {
        if (in_array($nextAction, ['start-workorder', 'move-to-workorder'])) {
            $request->validate([
                'item_description' => 'required',
            ]);
            if ($ticket->diagnostics->first()) {
                $prev_assessment = $ticket->diagnostics->first();
                $ticket->diagnostics()->detach($prev_assessment->id);
                $ticket->diagnostics->first()->forceDelete();
            }
            $modifiedRequestData['work_order_id'] = $ticket->work_order?->first()?->id;
            $modifiedRequestData['fault_item_id'] = $ticket->fault_item?->first()?->id;
            $modifiedRequestData['customer_id'] = $ticket->customer?->first()?->id;
            $workOrder = WorkOrderService::build()->create((object)$modifiedRequestData, $nextAction == 'start-workorder' ? 'in progress' : 'ready');

            if ($workOrder->wasRecentlyCreated) {
                $action = $nextAction == 'start-workorder' ? 'Started Work Order' : 'Moved to Work Order';
                Helper::Log($ticket, $action, 'info', Auth::user()->full_name . ' moved Item for WorkOrder', 'tools');
            }
            $ticket->work_order()->sync($workOrder->id);
            $ticket->update([
                'sub_status' => TicketPhaseStatusEnum::WORK_ORDER->value,
            ]);
            $checkin->update([
                'status' => CheckinStatusEnum::CONVERTED->value,
                'timer_status' => 'idle',
            ]);
        }
    }

    /**
     * @param Request $request
     * @param $nextAction
     * @param $customerQuote
     * @param $ticket
     * @return void
     */
    protected function handleCustomerQuoteCreationAndUpdate(Request $request, $nextAction, $checkin, &$customerQuote, &$ticket): void
    {
        if (in_array($nextAction, ['create-quote', 'move-to-quote'])) {
            $request->validate([
                'item_description' => 'required',
            ]);
            $customerQuote = CustomerQuoteService::query()->updateOrCreate(['id' => $request->customer_quote_id],
                [
                    'status' => CustomerQuoteStatusEnum::DRAFT->value,
                ]);
            $ticket->customer_quote()->sync($customerQuote->id);
            $ticket->sub_status = 'customer_quote';
            if ($customerQuote->wasRecentlyCreated) {
                Helper::Log($ticket, 'Quote Created', 'info', '<b>' . Auth::user()->full_name . '</b> created the quote', 'hand-holding-usd');
            }
            $ticket->update();

            $checkin->update([
                'status' => CheckinStatusEnum::CONVERTED->value,
                'timer_status' => 'idle',
            ]);
        }
    }

    /**
     * @param $nextAction
     * @param $ticket
     * @return void
     */
    protected function convertTicketToNextPhaseIfNeeded($nextAction, &$ticket): void
    {
        $nextActions = ["start-workorder", "move-to-workorder", "create-quote", "start-diagnostics"];
        if (in_array($nextAction, $nextActions)) {
            Helper::updatePhaseStatus($ticket->checkin()->first(), 'converted');
        }
    }

    public function todosForNextPhase($nextAction, $checkin, $ticket)
    {
        $nextActions = ["start-workorder", "move-to-workorder", "create-quote", "move-to-quote", "start-diagnostics"];
        if (!is_null($checkin->note) && in_array($nextAction, $nextActions)) {
            $data = ["type" => 'checkin note', "metadata" => $checkin->note];
            $note = NoteService::build()->createNote($data);
            $ticket->notes()->attach($note->id);
        }
    }

    /**
     * @param Request $request
     * @param $ticket
     * @return void
     */
    protected function syncAdditionalTicketDetails(Request $request, &$ticket): void
    {
        TicketTeamService::build()->syncTicketTeam($request->technician, $ticket);
        NoteService::build()->syncNotesAttachments($request->merge(['attachment_type' => 'checkin_attachment']), $ticket);
        // Additional functionality for broadcasting ticket status
        // Helper::broadcastTicketStatus($ticket);
    }

    /**
     * @param $ticket
     * @param $checkin
     * @param $customer
     * @param $quote
     * @return JsonResponse
     */
    protected function handlePaymentActionResponse($ticket, $checkin, $customer, $quote): JsonResponse
    {
        return response()->json([
                'ticket_id' => $ticket->id,
                'checkin_id' => $checkin->id,
                'customer' => $customer,
                'credit_balance' => $customer?->credit_account?->balance ?? 0.0,
                'total' => isset($quote) ? $quote->total : 0.0,
                'subtotal' => isset($quote) ? $quote->subtotal : 0.0,
            ] + Helper::getTicketPaymentsInfo($ticket, $quote) + Helper::getTicketDiscountTaxInfo($ticket, $quote));
    }

}
