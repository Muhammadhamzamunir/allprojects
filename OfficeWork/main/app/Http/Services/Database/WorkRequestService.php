<?php

namespace App\Http\Services\Database;

use App\Enums\CheckinStatusEnum;
use App\Facades\Helper;
use App\Http\Requests\StoreWorkRequestRequest;
use App\Models\Admin\Business;
use App\Models\Admin\Note;
use App\Models\Admin\WorkRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkRequestService
{
    /**
     * @return WorkRequest
     */
    public static function query(): WorkRequest
    {
        return new WorkRequest();
    }

    /**
     * @return WorkRequestService
     */
    public static function build(): WorkRequestService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public function getAllWorkRequests(): mixed
    {
        return $this->query()->where([
            ['business_branch_id', app('branch')->id],
            ['status','!=', 'converted']
        ])->orderBy('updated_at', 'desc')->get();
    }

    /**
     * @param $id
     * @return mixed
     */
    public function getWorkRequestById($id){
        return $this->query()->where('id', $id)->firstOrFail();
    }


    /**
     * @param $request
     * @return mixed
     */
    public function createWorkRequest($request): mixed
    {
        DB::transaction(function() use ($request, &$workRequest)  {
            $workRequest = WorkRequest::updateOrCreate(['id' => $request->id],
            $request->except(['notes','team', 'link_notes', 'attachments'])+
            [
                'business_branch_id' => isset($request->business_branch_id) ? $request->business_branch_id: app('branch')->id
            ]);
        });
        return $workRequest->refresh();
    }

    public function updateWorkRequest($request, $workRequest){
        DB::transaction(function() use ($request, &$workRequest)  {
            $workRequest = WorkRequest::updateOrCreate(['id' => $workRequest->id],
                $request->except(['notes','team', 'link_notes', 'attachments'])+
                ['require_quote' => $request->require_quote == "on" ? 1 : 0 ]+
                ['business_branch_id' =>  isset($request->business_branch_id) ? $request->business_branch_id: app('branch')->id]);
        });

        return $workRequest->refresh();
    }

    /**
     * @return JsonResponse|void
     */
    public function store($request)
    {
        if ($request->ajax()){
            DB::transaction(function () use($request, &$ticket, &$workRequest, &$checkin){
                $sub_status = 'work_request';
                $status = $request->status;
                if($request->schedule_type == 'none'){
                    $status = 'unscheduled';
                }

                if($request->status == 'converted'){
                    $sub_status = $request->sub_status;
                }
                $ticket = TicketService::build()->createTicket($sub_status, $request);
                if($ticket->work_request->first()?->status == 'converted') return false;

                if ($request->has('customer_id')){
                    $customer = CustomerService::query()->find($request->customer_id);
                    $ticket->customer()->sync($customer->id);
                }


                if ($request->has('end_user_id')){
                    $ticket->end_user()->sync($request->end_user_id);
                }

                $faultItem = null;
                if($request->filled('item_description')){
                    $faultItem = FaultItemService::build()->updateOrCreateFaultItem($request);
                    $ticket->fault_item()->sync($faultItem);
                }

                if($request->filled('delivery')){
                    $request->delivery_status = $request->delivery;
                    $checkout = CheckoutService::build()->updateOrCreate($request);
                    $checkout->ticket()->sync($ticket->id);
                }

                $appointment_id = null;
                if ($request->schedule_type == 'appointment'){
                    $appointment_id = AppointmentService::build()->updateOrCreate($request)?->id;
                }
                $workRequest = WorkRequestService::build()->createWorkRequest($request->merge(
                    [
                        'id' => $request->work_request_id,
                        'fault_item_id' => $faultItem?->id,
                        'status' => $status,
                        'appointment_id' => $appointment_id,
                        'note' => $request->internal_note,
                    ],
                ));
                if($workRequest->wasRecentlyCreated){
                    $status == 'scheduled' ?
                        Helper::Log($ticket, 'Request Scheduled', 'success', 'Request Scheduled', 'calendar-check'):
                        Helper::Log($ticket, 'Unscheduled Request Created', 'danger', 'Created Unscheduled Request', 'calendar');
                }
                $workRequest->ticket()->sync($ticket->id);
                NoteService::build()->syncNotesAttachments($request, $ticket);

                TicketTeamService::build()->syncTicketTeam($request->team, $ticket);
                if ($request->save_next_action == "start-checkin"){
                    $checkin = CheckinService::query()->create([
                        'status' => CheckinStatusEnum::PENDING->value,
                        'checkin_type' => $status
                    ]);
                    $ticket->checkin()->sync($checkin);
                    if ($checkin->wasRecentlyCreated) {
                        Helper::Log($ticket, 'Checkin Started', 'info', Auth::user()->full_name . ' created Checkin', 'tools');
                        $ticket->sub_status = 'checkin';
                        $ticket->update();

                        if(!is_null($workRequest->note)){
                            $data = ["type" => 'request note', "metadata" => $workRequest?->note];
                            $note = NoteService::build()->createNote($data);
                            $ticket->notes()->attach($note->id);
                        }
                        Helper::updatePhaseStatus($workRequest, 'converted');
                    }
                }

                //Helper::broadcastTicketStatus($ticket);
            });
            return response()->json(['data' => $ticket, 'request' => $workRequest, 'checkin' => $checkin]);
        }
    }
}
