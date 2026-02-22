<?php

namespace App\Http\Services\Database;

use App\Enums\CheckinStatusEnum;
use App\Events\Enums\CustomerQuoteStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Enums\TicketPhaseStatusEnum;
use App\Enums\TicketStatusEnum;
use App\Enums\WorkOrderStatusEnum;
use App\Enums\WorkRequestStatusEnum;
use App\Models\Admin\Ticket;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HigherOrderWhenProxy;

class TicketService
{
    public static int $COUNT = 10;

    /**
     * @return Ticket
     */
    public static function query(): Ticket
    {
        return new Ticket();
    }

    /**
     * @return TicketService
     */
    public static function build(): TicketService
    {
        return new self();
    }

    /**
     * @param $start
     * @param $end
     * @param $branches
     * @return array|Builder[]|Collection|HigherOrderWhenProxy[]
     */
    public function getAllTickets($start, $end, $branches = null): Collection|array
    {
        $query = $this->query()->with('payment')->when($start, function ($query) use($start, $end) {
            return $query->whereBetween('created_at' , [Carbon::parse($start)->toDateTimeString() , Carbon::parse($end)->toDateTimeString()]);
        });
        if ($branches != "null"){
            $branches_array = explode(',', $branches);
            $query->whereIn('business_branch_id', $branches_array);
        }
        return $query->get();
    }

    public function search(Request $request)
    {
            $start = $request->start;
            $end = $request->end;
            $query = $this->query()->currentBranch()->when($start, function ($query) use($start, $end) {
                return $query->whereBetween('created_at' , [Carbon::parse($start)->toDateTimeString() ,Carbon::parse($end)->toDateTimeString()]);
            })->when($request->filled('type'), fn($query) =>
                $query->where('status', $request->type)
            )->when($request->filled('phase'), fn($query) =>
                $query->where('sub_status', $request->phase)
            )->when($request->filled('employee'), fn($query) =>
                $query->where('employee', $request->employee)
            )->when($request->filled('priority'), fn($query) =>
                $query->where('priority', $request->priority)
            )->when($request->filled('keywords'), fn($query) =>
            $query->where('uid', 'like', '%'.$request->input('keywords').'%')
                ->orWhere('order_type', 'like', '%'.$request->input('keywords').'%')
                ->orWhereHas('customer', function ($query) use($request) {
                    return $query->where('first_name', 'like', '%'.$request->input('keywords').'%')->orWhere('last_name', 'like', '%'.$request->input('keywords').'%');
                })->orWhereHas('fault_item', function ($query) use($request) {
                    return $query->where('description', 'like', '%'.$request->input('keywords').'%')->orWhere('detailed_problem', 'like', '%'.$request->input('keywords').'%');
                })
            )->latest();
//            return $query->paginate(self::$COUNT);
            return $query->with([
                'customer',
                'end_user',
                'fault_item:description,detailed_problem',
                'checkin:id,created_at,status',
                'checkout',
                'payment:payment_amount'
            ])->paginate(self::$COUNT);

    }
    /**
     * @param $tickets
     * @param $phase
     * @return mixed
     */
    function getPhaseTickets($tickets, $phase): mixed
    {
        return $tickets->where(function ($ticket) use( $phase){
            return $ticket->sub_status === $phase;
        });
    }

    /**
     * @param $tickets
     * @param $phase
     * @param $enum_values
     * @return array
     */
    function getPhaseStatusTickets($tickets, $phase, $enum_values): array
    {
        $statuses = [];
        foreach ($enum_values as $enum_value){
            $statuses[$enum_value] = $tickets->where(function ($ticket) use( $phase, $enum_value){
                return $ticket->$phase->first()?->status === $enum_value;
            })->count();
        }
        return $statuses;
    }

    /**
     * @param $tickets
     * @return array
     */
    function getAllPhases($tickets): array
    {
        $data = [];
        foreach(TicketPhaseStatusEnum::values() as $phase){
            $phaseTickets = $this->getPhaseTickets($tickets, $phase);
            $phaseStatusEnum = WorkRequestStatusEnum::values();
            switch ($phase){
                case 'checkin':
                    $phaseStatusEnum = CheckinStatusEnum::values();
                    break;
                case 'work_order':
                    $phaseStatusEnum = WorkOrderStatusEnum::values();
                    break;
                case 'customer_quote':
                    $phaseStatusEnum = CustomerQuoteStatusEnum::values();
                    break;
                case 'invoice':
                    $phaseStatusEnum = InvoiceStatusEnum::values();
                    break;

            }
            $data[$phase] = $this->getPhaseStatusTickets($phaseTickets, $phase, $phaseStatusEnum);
        }

        return $data;
    }


    /**
     * @return mixed
     */
    public function getTicketsData($request): mixed
    {
        $query = $this->query()->currentBranch()->with('work_request', 'checkin', 'work_order', 'customer_quote', 'invoice');

        $query->when($request->has('start'), function ($query) use($request) {
            return $query->whereBetween('created_at' , [Carbon::parse($request->start)->toDateTimeString() , Carbon::parse($request->end)->toDateTimeString()]);
        });

        $tickets = $query->orderBy('updated_at', 'desc')->get();

        return [
            'tickets' => $tickets,
            'ticket_counts' => [
                TicketStatusEnum::OPEN->value => $tickets->whereIn('status', [TicketStatusEnum::OPEN->value])->whereNotIn('sub_status', [TicketPhaseStatusEnum::WORK_REQUEST->value])->count(),
                TicketStatusEnum::CLOSED->value => $tickets->where('status', TicketStatusEnum::CLOSED->value)->count(),
                TicketStatusEnum::CANCELLED->value => $tickets->where('status', TicketStatusEnum::CANCELLED->value)->count(),
            ],
        ]+ $this->getAllPhases($tickets);
    }

    /**
     * @param $customer_id
     * @return mixed
     */
    public function getCustomerTickets($customer_id): mixed
    {
       return $this->query()->orderBy('updated_at', 'desc')->get()->where(function ($ticket) use($customer_id){
            return  $ticket->customer->first()->id == $customer_id;
        });
    }

    /**
     * @param $customer_id
     * @return mixed
     */
    public function getCustomerHistory($customer_id): mixed
    {
        return $this->query()->whereHas('customer', function ($query) use ($customer_id){
            $query->where('customers.id', $customer_id)->whereIn('status', [TicketStatusEnum::CLOSED->value]);
        })->with(['fault_item:description,detailed_problem', 'checkin', 'quote:total'])->latest()->get()
            ->map(function ($ticket){
            $fault_item = $ticket->fault_item->first();
            $checkin = $ticket->checkin->first();
            return collect([
                'uid' => $ticket->uid,
                'status' => $ticket->status,
                'order_type' => $ticket->order_type,
                'days_in' => !is_null($checkin) ? \Illuminate\Support\Carbon::parse($checkin->created_at)->diffForHumans(\Illuminate\Support\Carbon::now(),  \Carbon\CarbonInterface::DIFF_ABSOLUTE) : '-',
                'total' => !is_null($ticket->quote->first()) ? $ticket->quote->first()->total : '0',
                'created_at' => !is_null($checkin) ? $checkin->created_at->format('d M Y') : '-',
                'fault_item' => $fault_item,
                'checkin' => $checkin
            ]);
        });
    }

    /**
     * @param $status
     * @param $request
     * @return mixed
     */
    public function createTicket($status, $request): mixed
    {
        DB::transaction(function() use ($status, $request, &$ticket)  {
            $ticket = Ticket::find($request->ticket_id);
            if(isset($ticket)){
                $ticket->pre_approval = $request->has('pre_approval') ? $request->pre_approval  : $ticket->pre_approval;
                $ticket->due_date = $request->has('due_date') ? $request->due_date  : $ticket->due_date;
                $ticket->priority = $request->has('priority') ? $request->priority  : $ticket->priority;
                $ticket->order_type = $request->has('order_type') ? $request->order_type  : $ticket->order_type;
                $ticket->checklist_type = $request->has('checklist_type') ? $request->checklist_type  : $ticket->checklist_type;
                $ticket->pre_checklist = $request->has('pre_checklist') ? $request->pre_checklist  : $ticket->pre_checklist;
                $ticket->post_checklist = $request->has('post_checklist') ? $request->post_checklist  : $ticket->post_checklist;
                $ticket->location_type = $request->has('location_type') ? $request->location_type  : $ticket->location_type;
                $ticket->location_number = $request->has('location_number') ? $request->location_number  : $ticket->location_number;
                $ticket->require_quote = $request->has('require_quote') ? $request->require_quote  : $ticket->require_quote;
                $ticket->update();
            }else{
                $ticket = Ticket::create(
                    [
                        'sub_status' => $status,
                        'priority' => $request->priority ?? 'not set',
                        'order_type' => $request->order_type,
                        'pre_approval' => $request->pre_approval ?? null,
                        'due_date' => $request->due_date ?? null,
                        'checklist_type' => $request->checklist_type ?? null,
                        'pre_checklist' => $request->pre_checklist ?? null,
                        'post_checklist' => $request->post_checklist ?? null,
                        'location_type' => $request->location_type ?? null,
                        'location_number' => $request->location_number ?? null,
                        'require_quote' => isset($request->require_quote),
                        'business_branch_id' => $request->business_branch_id ?? session()->get('business_branch')->id,
                    ]
                );
            }

        });
        return $ticket->refresh();
    }


    /**
     * @param $request
     * @return mixed
     */
    public function revenueByMonth($request): mixed
    {
        $branches_array = explode(',', $request->branch);
        $query = $this->query()->whereIn('business_branch_id', $branches_array);
        return $query->whereYear('created_at', \Illuminate\Support\Carbon::parse($request->start)->year)->get()->groupBy(function($val) {
            return $val->created_at->format('m');
        })->map(function ($month){
            return $month->map(function ($ticket){
                $payments = $ticket->payment()->get();
                if (!$payments->isEmpty()){
                    return $payments?->sum('payment_amount');
                }
                return 0.0;
            })->sum();
        });
    }

    /**
     * @param $request
     * @return mixed
     */
    public function revenueByLocationMonth($request): mixed
    {
        return $this->query()->whereYear('created_at', \Illuminate\Support\Carbon::parse($request->start)->year)->get()->groupBy(function($val) {
            return $val->created_at->format('m');
        })->map(function ($month){
            return $month->groupBy('business_branch_id')->mapWithKeys(function ($val, $key){
                $branch_name = BusinessBranchService::build()->getBranchName($key);
                return [ $branch_name => $val ];
            })->map(function ($month){
                return $month->map(function ($ticket){
                    $payments = $ticket->payment()->get();
                    if (!$payments->isEmpty()){
                        return $payments?->sum('payment_amount');
                    }
                    return 0.0;
                })->sum();
            })->values();
        });
    }


}
