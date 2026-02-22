<?php

namespace App\Http\Controllers\Admin;

use App\Events\Enums\CustomerQuoteStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\CheckinService;
use App\Http\Services\Database\CheckoutService;
use App\Http\Services\Database\CustomerQuoteService;
use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\FaultItemService;
use App\Http\Services\Database\NoteService;
use App\Http\Services\Database\QuoteService;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\WorkOrderService;
use App\Models\Admin\Attachment;
use App\Models\Admin\CustomerQuote;
use App\Models\Admin\Ticket;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class CustomerQuoteController extends Controller
{
    /**
     * @return Application|Factory|View
     */
    public function index(): Factory|View|Application
    {
        $quotes = CustomerQuoteService::build()->getAll();
        return view('dashboard.pages.quote._all')->with(['quotes' => $quotes]);
    }


    /**
     * @return Application|Factory|View
     */
    public function create(): Factory|View|Application
    {
        return view('dashboard.pages.quote.add');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'customer_id' => 'required',
            'quote' => 'required',
        ]);

        if ($request->ticket_id){
            DB::transaction(function () use ($request, &$ticket, &$workOrder){
                $ticket = TicketService::build()->createTicket('customer_quote', $request);
                $customerQuote = CustomerQuoteService::build()->create($request->customer_quote_id, $request);
                if($customerQuote->wasRecentlyCreated){
                    Helper::Log($ticket, 'Customer Quote', 'info', '<b>'.Auth::user()->full_name.'</b> created the quote', 'hand-holding-usd');
                }
                $customerQuote->update(['note' => $request->internal_note]);
                QuoteService::build()->syncQuote($request, $ticket);
                NoteService::build()->syncNotesAttachments($request, $customerQuote);

                if ($request->save_next_action == 'move-to-workorder' || $request->save_next_action == 'start-workorder'){
                    $workOrder = WorkOrderService::build()->create($request->merge([
                        'work_order_id' => $ticket->work_order?->first()?->id
                    ]), $request->save_next_action == 'start-workorder' ? 'in progress' : 'ready');
                    $ticket->work_order()->sync($workOrder->id);
                    $ticket->sub_status = 'work_order';
                    $ticket->update();
                    if($workOrder->wasRecentlyCreated){
                        Helper::Log($ticket, 'Work Order Started', 'info', '<b>'.Auth::user()->full_name.'</b> created the WorkOrder', 'tools');
                    }

                    if (!is_null($customerQuote->note) && in_array($request->save_next_action, ['move-to-workorder', 'start-workorder'])){} {
                        $data = ["type" => 'Quote note', "metadata" => $customerQuote->note];
                        $note = NoteService::build()->createNote($data);
                        $ticket->notes()->attach($note->id);
                    }

                    Helper::updatePhaseStatus($customerQuote, CustomerQuoteStatusEnum::CONVERTED->value);
                }
                if($request->save_next_action == 'mark-as-approved'){
                    Helper::updatePhaseStatus($customerQuote, CustomerQuoteStatusEnum::APPROVED->value);
                    Helper::Log($ticket, 'Quote Approved', 'success', 'Quote Approved', 'hand-holding-usd');
                }
                if (in_array($request->save_next_action, ['reject', 'mark-as-rejected'])){
                    Helper::updatePhaseStatus($customerQuote, CustomerQuoteStatusEnum::REJECTED->value);
                    Helper::Log($ticket, 'Quote Rejected', 'danger', 'Quote Rejected', 'hand-holding-usd');
                }
                if($request->save_next_action == 'send-to-customer'){
                    Helper::updatePhaseStatus($customerQuote, CustomerQuoteStatusEnum::AWAITING_APPROVAL->value);
                    Helper::Log($ticket, 'Quote Sent to Customer', 'success', 'Quote Approved', 'hand-holding-usd');
                }
                Helper::changeLastUpdated($ticket);
            });

            return response()->json(['data' => $ticket, 'work_order' => $workOrder]);

        }else{
            DB::transaction(function () use ($request, &$customerQuote){
                $faultItem = FaultItemService::build()->updateOrCreateFaultItem($request);

                $customerQuote = CustomerQuoteService::build()->store($request->merge([
                    'fault_item_id' => $faultItem->id,
                    'customer_quote_id' => $request->customer_quote_id,
                ]));

                if ($request->quote != "null"){
                    $quote = QuoteService::build()->storeQuote($request);
                    $customerQuote->quote()->save($quote);
                }

                if ($request->save_next_action == 'reject'){
                    Helper::updatePhaseStatus($customerQuote, 'rejected');
                }

                if($request->save_next_action == 'send-to-customer'){
                    Helper::updatePhaseStatus($customerQuote, 'waiting for approval');
                }

                if($request->save_next_action == 'none'){
                    if(!isset($quote)){
                        Helper::updatePhaseStatus($customerQuote, 'draft');
                    }else{
                        Helper::updatePhaseStatus($customerQuote, $request->status);
                    }
                }
            });

            if($request->save_next_action == 'move-to-checkin') {
                DB::transaction(function () use ($request, &$ticket, $customerQuote ) {
                    $ticket = TicketService::build()->createTicket('checkin', $request);
                    $ticket->update();

                    $ticket->fault_item()->sync($customerQuote?->fault_item->id);
                    $ticket->customer()->sync($customerQuote?->customer->id);

                    $checkin = CheckinService::build()->updateOrCreate($request->merge([
                        'id' => $request->checkin_id,
                        'checkin_only' => true,
                        'checkin_type' => 'walkin',
                        'status' => 'pending'
                    ]));

                    $ticket->checkin()->sync($checkin->id);

                    $ticket->quote()->sync($customerQuote->quote->id);

                    Helper::updatePhaseStatus($customerQuote, 'converted');
                });
                return response()->json(['data' => $ticket]);
            }

            return response()->json(['data' => $customerQuote]);
        }
    }

    /**
     * @param Request $request
     * @param CustomerQuote $quote
     * @return Application|Factory|View
     */
    public function edit(Request $request, CustomerQuote $quote): Factory|View|Application
    {
        $view = !$quote->ticket->first() ? 'dashboard.pages.quote.add': 'dashboard.pages.quote.edit-customer-quote';
        return view($view)->with(['customerQuote' => $quote, 'redirect' => $request->redirect]);
    }

    /**
     * @param CustomerQuote $quote
     * @return RedirectResponse
     */
    public function destroy(CustomerQuote $quote): RedirectResponse
    {
        $quote->delete();
        return redirect()->route('quote.index');
    }
}
