<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CheckinStatusEnum;
use App\Events\Enums\CustomerQuoteStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Enums\TicketPhaseStatusEnum;
use App\Enums\TicketStatusEnum;
use App\Enums\WorkOrderStatusEnum;
use App\Enums\WorkRequestStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\CustomerService;
use App\Http\Services\Database\FaultItemService;
use App\Http\Services\Database\ItemOptionService;
use App\Http\Services\Database\SaleService;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\UserService;
use App\Models\Admin\Sale;
use App\Models\Admin\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class StatisticsController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function __invoke(Request $request): JsonResponse
    {
        // Get All tickets Filtered based on the start and end Dates and Location
        $tickets = TicketService::build()->getAllTickets($request->start, $request->end, $request->branch);

        $invoices = collect($tickets)
            ->map(function ($ticket) {
                return $ticket->invoice->first();
            })->whereNotIn('status', [InvoiceStatusEnum::PAID->value])
            ->groupBy('status')->map(function ($type){
                return $type->sum('invoice_amount');
            });

        $filteredStatuses = collect(InvoiceStatusEnum::values())
            ->reject(function ($value) {
                return in_array($value, ['paid']);
            });
        $invoices = collect($filteredStatuses)
            ->mapWithKeys(function ($type) use ($invoices) {
                return [$type => $invoices->get($type, 0.0)];
            })->merge(collect(['total' => $invoices->sum()]));


        // Get Customers and Group by status i.e LEAD, NEW
        $all_customers = CustomerService::build()->get($request->start, $request->end)->groupBy(function ($customer) {
            return $customer->lead ? 'lead' : 'converted';
        })->map(function ($item){
           return $item->count();
        });
        $all_customers = $this->appendRemainingCustomersType($all_customers);

        // Get Checkin Types by COUNT
        $checkin_types = collect($tickets)
            ->map(function ($ticket) {
                return $ticket->checkin->first();
            })
            ->filter()
            ->groupBy('checkin_type')
            ->map->count();

        $all_checkin_types = ['walkin','mailin','online','scheduled','onsite','remote','pickup'];
        // Ensure all checkin types are included with at least a count of 0
        $checkin_types = collect($all_checkin_types)
            ->mapWithKeys(function ($type) use ($checkin_types) {
                return [$type => $checkin_types->get($type, 0)];
            });

        // GET All Tickets GroupBY BusinessBranchId
        $tickets_by_businesses = $tickets->groupBy('business_branch_id')->mapWithKeys(function ($val, $key){
            $branch_name = BusinessBranchService::build()->getBranchName($key);
            return [ $branch_name => $val ];
        });

        // Get All Business Ticket Revenue
        $revenue = $tickets_by_businesses->map(function ($business_branch){
            return $business_branch->map(function ($ticket){
                $payments = $ticket->payment()->get();
                if (!$payments->isEmpty()){
                    return $payments?->sum('payment_amount');
                }
                return 0.0;
            })->sum();
        });


        $revenue = $this->appendRemainingBranches($revenue);
        // Get All Business Sales Revenue
        $saleRevenue = SaleService::query()->revenue($request);
        $balance = $tickets_by_businesses->map(function ($business_branch){
            return $business_branch->map(function ($ticket){
                $payments = $ticket->payment()->get();
                if (!$payments->isEmpty()){
                    return $payments?->sum('balance_amount');
                }
                return 0.0;
            })->sum();
        });

        // Return All Stats in Response
        return response()->json(['data' => [
            'revenue' => [
                'total' =>  $revenue->sum() + $saleRevenue,
                'locations' => $revenue,
                'ticketRevenue' => $revenue->sum(),
                'saleRevenue' => $saleRevenue
            ],

            'tickets' => [
                'counts' => [
                    'total' => $tickets->count(),
                    TicketStatusEnum::OPEN->value => $tickets->whereIn('status', [TicketStatusEnum::OPEN->value])->count(),
                    TicketStatusEnum::CLOSED->value => $tickets->where('status', TicketStatusEnum::CLOSED->value)->count(),
                    TicketStatusEnum::CANCELLED->value => $tickets->where('status', TicketStatusEnum::CANCELLED->value)->count(),
                ],
                'phases' => TicketService::build()->getAllPhases($tickets)
            ],

            'customers' => [
                'total' => $all_customers->sum(),
                'type' => $all_customers
            ],

            'balance' => [
                'total' => number_format($balance->sum(), 2),
                'locations' => $balance
            ],
            'invoices' => $invoices,

            'checkin_types' => $this->appendRemainingCheckinTypes($checkin_types),
            'sales_revenue_by_month' => $this->appendRemainingMonths(SaleService::query()->revenueByMonth($request))->sortKeys(),
            'tickets_revenue_by_month' => $this->appendRemainingMonths(TicketService::build()->revenueByMonth($request))->sortKeys(),
            'tickets_revenue_by_month_locations' => TicketService::build()->revenueByLocationMonth($request),
        ]]);
    }

    /**
     * @param $array
     * @return mixed
     */
    public function appendRemainingAppointments($array): mixed
    {
        foreach (array_diff(["onsite", 'instore', 'pickup'], $array->keys()->toArray()) as $month) {
            if (!array_key_exists($month, $array->toArray())) {
                $array[$month] = 0;
            }
        }
        return $array;
    }
    /**
     * @param $array
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function appendRemainingBranches($array): mixed
    {
        $remainingBranches = array_diff(session()->get('business_branch')?->business->business_branch->pluck('branch_name')->toArray(), $array->keys()->toArray());
        foreach ($remainingBranches as $branch) {
            if (!array_key_exists($branch, $array->toArray())) {
                $array[$branch] = 0.0;
            }
        }
        return $array;
    }


    /**
     * @param $collection
     * @return Collection
     */
    public function appendRemainingMonths($collection): Collection
    {
        $months = range(1, 12); // Generate months as integers from 1 to 12

        // Ensure all existing keys are converted to integers
        $normalizedCollection = collect();
        foreach ($collection->toArray() as $key => $value) {
            $normalizedCollection[(int)$key] = $value;
        }

        $existingMonths = $normalizedCollection->keys()->toArray();

        $remainingMonths = array_diff($months, $existingMonths);

        foreach ($remainingMonths as $month) {
            $normalizedCollection[$month] = 0.0; // Add missing months with zero value
        }

        $sortedCollection = $normalizedCollection->toArray();
        ksort($sortedCollection); // Sort the array by keys

        return collect($sortedCollection);
    }

    /**
     * @param $array
     * @return mixed
     */
    public function appendRemainingCheckinTypes($array): mixed
    {
        foreach (array_diff(["mailin", 'walkin', 'pickup'], $array->keys()->toArray()) as $month) {
            if (!array_key_exists($month, $array->toArray())) {
                $array[$month] = 0;
            }
        }
        return $array;
    }

    /**
     * @param $array
     * @return mixed
     */
    public function appendRemainingStatus($array){
        foreach (array_diff(["open", "closed"], $array->keys()->toArray()) as $month) {
            if (!array_key_exists($month, $array->toArray())) {
                $array[$month] = 0;
            }
        }
        return $array;
    }

    /**
     * @param $array
     * @return mixed
     */
    public function appendRemainingCustomersType($array){
        foreach (array_diff(["lead", "converted"], $array->keys()->toArray()) as $type) {
            if (!array_key_exists($type, $array->toArray())) {
                $array[$type] = 0;
            }
        }
        return $array;
    }

}
