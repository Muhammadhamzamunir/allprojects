<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkRequestRequest;
use App\Http\Services\Database\CheckoutService;
use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\FaultItemService;
use App\Http\Services\Database\NoteService;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\WorkRequestService;
use App\Models\Admin\TicketTeam;
use App\Models\Admin\WorkRequest;
use App\Traits\StoreRequestTrait;
use Dflydev\DotAccessData\Data;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkRequestController extends Controller
{
    use StoreRequestTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $workRequests = WorkRequestService::build()->getAllWorkRequests();
        return view('dashboard.pages.work_requests._all')->with(['workRequests' => $workRequests]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.pages.work_requests.add');
    }


    public function show(WorkRequest $request){
        $ticket = $request->ticket->first();
        return response()->json([
            'appointment' => $request->appointment,
            'staff' => $request->appointment->user,
            'work_request' => $request,
            'ticket' => $ticket,
            'fault_item' => $ticket->fault_item->first(),
            'customer' => $ticket->customer->first(),
            'teams' => $ticket->teams,
            'notes' => $ticket->notes->filter(function ($note){
               return $note->type == 'Appointment Note';
            })->last(),
        ]);
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Admin\WorkRequest  $workRequest
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $_request, WorkRequest $request)
    {
        return view('dashboard.pages.work_requests.add')->with(['workRequest' => $request, 'redirect' => $_request->redirect]);
    }

    public function update(Request $request, WorkRequest $workRequest){

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Admin\WorkRequest  $workRequest
     * @return \Illuminate\Http\Response
     */
    public function destroy(WorkRequest $request)
    {
        $request->delete();
        $workRequests = WorkRequestService::build()->getAllWorkRequests();
        return redirect()->back()->with(['workRequests' => $workRequests]);
    }
}
