<?php

namespace App\Http\Services\Database;

use App\Facades\Helper;
use App\Models\Admin\Diagnostic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class DiagnosticService
{
    /**
     * @return Diagnostic
     */
    public static function query(): Diagnostic
    {
        return new Diagnostic();
    }

    /**
     * @return DiagnosticService
     */
    public static function build(): DiagnosticService
    {
        return new self();
    }

    /**
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function getAllAssessments(): mixed
    {
        return $this->query()->where([
            ['business_branch_id', '=',  session()->get('business_branch')->id],
            ['status','!=', 'converted']
        ])->orderBy('updated_at', 'desc')->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function createAssessment($request): mixed
    {
        DB::transaction(function() use ($request, &$assessment)  {
            $assessment = Diagnostic::updateOrCreate(['id' => $request->assessment_id],
                [
                    'business_branch_id' => session()->get('business_branch')->id,
                ]
            );
        });
        return $assessment->refresh();
    }

    /**
     * @param Request $request
     * @return JsonResponse|mixed
     */
    public function store(Request $request): mixed
    {
        $result = DB::transaction(function () use ($request) {
            return $this->handleTicketCreation($request);
        });

        if ($request->save_next_action === 'payment') {
            return $this->handlePaymentResponse($result);
        }

        return $result;
    }

    /**
     * @param $request
     * @return array
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected function handleTicketCreation($request): array
    {
        $ticket = TicketService::build()->createTicket('diagnostics', $request);
        $this->updateDiagnostic($ticket, $request, $diagnostic);
        $faultItem = FaultItemService::build()->updateOrCreateFaultItem($request);
        $ticket->fault_item()->sync($faultItem);
        $customer = CustomerService::query()->find($request->customer_id);
        $ticket->customer()->sync($customer->id);

        $nextAction = $request->save_next_action;
        $actionResult = $this->handleNextAction($ticket, $request, $nextAction, $diagnostic);

        if ($request->completed === 'true') {
            $this->completeDiagnostics($ticket, $request);
        }
        $this->syncAdditionalTicketDetails($request,$ticket);

        return [
            'ticket' => $ticket,
            'diagnostics' => $ticket->diagnostics->first(),
            'workOrder' => $actionResult['workOrder'] ?? null,
            'checkin' => $ticket->checkin->first() ?? null,
        ];
    }

    /**
     * @param $ticket
     * @param $request
     * @param $diagnostic
     * @return void
     */
    protected function updateDiagnostic($ticket, $request, &$diagnostic): void
    {
        $diagnostic = $ticket->diagnostics->first();
        $diagnostic->update(['note' => $request->internal_note]);
        if ($diagnostic->status === 'converted') {
            throw new \Exception('Diagnostic already converted');
        }
    }

    /**
     * @param $ticket
     * @param $request
     * @param $nextAction
     * @param $diagnostic
     * @return array|null
     */
    protected function handleNextAction($ticket, $request, $nextAction, $diagnostic): ?array
    {
        $nextActions = ["start-workorder", "move-to-workorder", "create-quote", "move-to-quote"];

        if (!is_null($diagnostic->note) && in_array($nextAction, $nextActions)) {
            $data = ["type" => 'diagnostics note', "metadata" => $diagnostic->note];
            $note = NoteService::build()->createNote($data);
            $ticket->notes()->attach($note->id);
        }

        if (in_array($nextAction, $nextActions)) {
            return $this->processNextAction($ticket, $request, $nextAction);
        }
        return [];
    }

    /**
     * @param $ticket
     * @param $request
     * @param $nextAction
     * @return array|void|null
     */
    protected function processNextAction($ticket, $request, $nextAction)
    {
        switch ($nextAction) {
            case 'create-quote':
                return $this->createQuote($ticket, $request);
            case 'move-to-workorder':
            case 'start-workorder':
                return ['workOrder' => $this->startOrMoveToWorkOrder($ticket, $request, $nextAction)];
        }
    }

    /**
     * @param $ticket
     * @param $request
     * @return void
     */
    protected function createQuote($ticket, $request): void
    {
        $customerQuote = CustomerQuoteService::build()->create($request->customer_quote_id, $request->merge(['status' => 'draft']));
        $ticket->customer_quote()->sync($customerQuote->id);
        $ticket->sub_status = 'customer_quote';
        Helper::Log($ticket, 'Customer Quote', 'info', Auth::user()->full_name . ' created the quote', 'hand-holding-usd');
    }

    /**
     * @param $ticket
     * @param $request
     * @param $nextAction
     * @return mixed
     */
    protected function startOrMoveToWorkOrder($ticket, $request, $nextAction): mixed
    {
        $quote = QuoteService::build()->syncQuote($request, $ticket);
        $waitForParts = isset($quote) && QuoteService::build()->checkIfWaitParts($quote);
        $workOrderStatus = $waitForParts ? 'waiting for parts' : ($nextAction === 'start-workorder' ? 'in progress' : 'ready');
        $workOrder = WorkOrderService::build()->create($request->merge(['work_order_id' => $ticket->work_order?->first()?->id]), $workOrderStatus);
        $ticket->work_order()->sync($workOrder->id);
        $ticket->sub_status = 'work_order';
        $ticket->update();
        if ($workOrder->wasRecentlyCreated) {
            Helper::Log($ticket, 'Work Order Started', 'secondary', Auth::user()->full_name . ' created Work Order', 'tools');
        }
        return $workOrder;
    }

    protected function syncAdditionalTicketDetails(Request $request, &$ticket): void
    {
        TicketTeamService::build()->syncTicketTeam($request->technician, $ticket);
        NoteService::build()->syncNotesAttachments($request->merge(['attachment_type' => 'diagnostics_attachment']), $ticket);
        // Additional functionality for broadcasting ticket status
        // Helper::broadcastTicketStatus($ticket);
    }

    /**
     * @param $ticket
     * @param $request
     * @return void
     */
    protected function completeDiagnostics($ticket, $request): void
    {
        Helper::Log($ticket, 'Diagnostics Completed', 'info', Auth::user()->full_name . ' completed the Diagnostic', 'diagnoses');
        Helper::updatePhaseStatus($ticket->diagnostics->first(), 'completed');
    }

    /**
     * @param $result
     * @return JsonResponse
     */
    protected function handlePaymentResponse($result): JsonResponse
    {
        $quote = $result['quote'] ?? null;
        return response()->json([
                'ticket_id' => $result['ticket']->id,
                'checkin_id' => $result['checkin']?->id,
                'total' => $quote ? $quote->total : 0,
                'subtotal' => $quote ? $quote->subtotal : 0,
                'discount' => $quote ? $quote->total_discount : 0.0,
                'tax' => $quote ? $quote->total_tax : 0.0,
            ] + Helper::getTicketPaymentsInfo($result['ticket'], $quote));
    }


}
