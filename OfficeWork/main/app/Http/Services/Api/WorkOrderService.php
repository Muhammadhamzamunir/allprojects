<?php

namespace App\Http\Services\Api;

use App\Enums\WorkOrderStatusEnum;
use App\Events\Api\WorkOrderTimerUpdated;
use App\Facades\Helper;
use App\Http\Resources\Api\EmployeeScheduleResource;
use App\Http\Resources\Api\UserResource;
use App\Http\Services\Database\LeadService;
use App\Models\Admin\FaultItem;
use App\Models\Admin\WorkOrder;
use App\Http\Services\Core\EventService;
use App\Models\Api\EmployeeSchedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class WorkOrderService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return WorkOrder::query();
    }

    /**
     * @return WorkOrderService
     */
    public static function query(): WorkOrderService
    {
        return new self();
    }

    public function get(Request $request): object
    {
        $queryValue = $request->input('query');

        $build = FaultItemService::build()
            ->select([
                'id',
                'asset_id',
                'registry_id',
                'service_id',
                'status_id',
                'work_order_id',
                'catalog_id',
                'business_branch_id',
                'employee_id',
                'serial_number',
                'schedule_date',
                'duration',
                'created_at',
                'updated_at',
            ])
            ->with([
                'faultItemTimers',
                'quote',
                'registry',
                'workOrder.lead.client.clientable',
                'workOrder.lead.client.business',
                'workOrder.lead.status',
                'workOrder.references',
                'workOrder.estimates',
                'location_catalog',
                'service',
                'status.status_group',
                'employee',
                'quote.quoteItems',
                'workOrder.orderType',
                'workOrder.payments',
                'workOrder.invoices',
            ]);

        // Search
        $build->when($request->filled('query'), function ($q) use ($queryValue) {
            $q->where(function ($sq) use ($queryValue) {
                $sq->where('serial_number', 'like', "%{$queryValue}%")
                    ->orWhereHas('location_catalog', fn($l) => $l->where('name', 'like', "%{$queryValue}%"))
                    ->orWhereHas('registry', fn($rq) => $rq->whereNameLikeWithParents($queryValue))
                    ->orWhereHas('workOrder', function ($wq) use ($queryValue) {
                        $wq->where('uid', 'like', "%{$queryValue}%")
                            ->orWhere('barcode_number', 'like', "%{$queryValue}%")
                            ->orWhereHas('orderType', fn($t) => $t->where('name', 'like', "%{$queryValue}%"))
                            ->orWhereHas('lead.client.clientable', function ($c) use ($queryValue) {
                                $c->where('first_name', 'like', "%{$queryValue}%")
                                    ->orWhere('last_name', 'like', "%{$queryValue}%")
                                    ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%{$queryValue}%")
                                    ->orWhere('phone', 'like', "%{$queryValue}%")
                                    ->orWhere('email', 'like', "%{$queryValue}%");
                            })->orWhereHas('lead.client.business', function ($c) use ($queryValue) {
                                $c->where('name', 'like', "%{$queryValue}%");
                            });
                    });
            });
        });
//
//        // Date range (applies to parent work order creation time)
        $build->when(!empty(json_decode($request->input('date_range'))), function ($q) use ($request) {
            $range = json_decode($request->get('date_range'), true);
            if (is_array($range) && count($range) === 2) {
                $q->whereBetween('created_at', $range);
            }
        });
//
//        // Dynamic filters (ported to fault-item root)
        $build->when($request->filled('filters'), function ($q) use ($request) {
            $filters = json_decode($request->get('filters'));
            $containStatusFilter = false;

            foreach ($filters as $filter) {
                if (empty($filter->selected)) continue;

                if ($filter->id === 'priority') {
                    $q->whereHas('workOrder', fn($s) => $s->whereIn('priority', $filter->selected));
                }   elseif ($filter->id === 'status') {
                    $containStatusFilter = true;
                    $q->whereHas('status', fn($s) => $s->whereIn('name', $filter->selected));
                } elseif ($filter->id === 'branches') {
                    // Branch lives on work orders
                    $q->whereHas('workOrder', fn($w) => $w->whereIn('business_branch_id', $filter->selected));
                } elseif ($filter->id === 'order_type') {
                    $q->whereHas('workOrder.orderType', fn($ot) => $ot->whereIn('name', $filter->selected));
                } else {
                    $q->whereHas('workOrder', function( $wq) use ($filter) {
                        $wq->whereIn($filter->id, $filter->selected);
                    });
                }
            }

            if (!$containStatusFilter) {
                $q->where(function ($inner) {
                    $inner->whereHas('status', fn($s) => $s->where('name', '!=', 'archived'))
                        ->orWhereNull('status_id');
                });
            }
        }, function ($q) {
            $q->where(function ($inner) {
                $inner->whereHas('status', fn($s) => $s->where('name', '!=', 'archived'))
                    ->orWhereNull('status_id');
            });
        });

        // Employee filter (fixing param name inconsistency)
        $build->when($request->filled('employees'), function ($q) use ($request) {
            $ids = json_decode($request->get('employees'), true) ?? [];
            if (count($ids) > 0) {
                $q->whereIn('employee_id', $ids);
            }
        })->orderByDesc('created_at');

        $perPage = (int) ($request->input('count') ?? self::$COUNT);
        $paginationData = $build->paginate($perPage);

        // Return each fault item with its parent work order payload
        return (object)[
            'data' => $paginationData->items(),
            'pagination' => $paginationData,
        ];
    }
    /**
     * @param Request $request
     * @return object
     */
    public function getAll(Request $request): object
    {
        $queryValue = $request->input('query');

        // Start building the query
        $build =  $this->build()
            // Eager load all necessary relationships first
            ->with([
                'lead.client.clientable', // Eager load customer via lead
                'lead.client.business', // Eager load customer via lead
                'lead.status', // Eager load customer via lead
                'references',
                'estimates',
                'faultItems.asset', // Eager load asset for fault items
                'faultItems.location_catalog',
                'faultItems.service',
                'faultItems.status.status_group', // Eager load status and its group
                'faultItems.employee',
                'faultItems.quote.quoteItems',
                'orderType',
                'payments',
                'invoices',
            ]);

        // Apply search filters
        $build->when($request->filled('query'), function($query) use ($queryValue) {
            $query->where('uid', 'like', '%' . $queryValue . '%')
                ->orWhereHas('lead.customer', function ($subQuery) use ($queryValue) {
                    $subQuery->where('first_name', 'like', '%' . $queryValue . '%')
                        ->orWhere('last_name', 'like', '%' . $queryValue . '%')
                        ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%' . $queryValue . '%')
                        ->orWhere('email', 'like', '%' . $queryValue . '%')
                        ->orWhere('business_name', 'like', '%' . $queryValue . '%');
                })
                ->orWhere('barcode_number', 'like', '%' . $queryValue . '%')
                ->orWhereHas('fault_item', function ($subQuery) use ($queryValue) {
                    $subQuery->where('note', 'like', '%' . $queryValue . '%')->orWhere('serial_number', 'like', '%' . $queryValue . '%');
                })
                ->orWhereHas('orderType', function ($subQuery) use ($queryValue) {
                    $subQuery->where('name', 'like', '%' . $queryValue . '%');
                })
                ->orWhereHas('faultItems.location_catalog', function ($subQuery) use ($queryValue) {
                    $subQuery->where('name', 'like', '%' . $queryValue . '%');
                })
                ->orWhereHas('faultItems.asset', function ($subQuery) use ($queryValue) {
                    $subQuery->where('directories', 'like', '%' . $queryValue . '%');
                });
        });

        // Apply date range filter
        $build->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'));
            $query->whereBetween('created_at', $dateRange);
        });

        // Apply dynamic filters
        $build->when($request->filled('filters'), function ($query) use ($request) {
            $filters = json_decode($request->get('filters'));
            $containStatusFilter = false;

            foreach ($filters as $filter) {
                if (!empty($filter->selected)) {
                    if ($filter->id === 'status') {
                        $containStatusFilter = true;
                        $query->whereHas('faultItems.status', function ($query) use ($filter) {
                            $query->whereIn('name', $filter->selected);
                        });
                    } else if ($filter->id === 'branches') {
                        $query->whereIn('business_branch_id', $filter->selected);
                    }  else if ($filter->id === 'order_type') {
                        $query->whereHas('orderType', function ($subQuery) use ($filter) {
                            $subQuery->whereIn('name', $filter->selected);
                        });
                    } else {
                        $query->whereIn($filter->id, $filter->selected);
                    }
                }
            }

            if(!$containStatusFilter) {
                $query->where(function ($q) {
                    $q->whereHas('faultItems.status', function ($s) {
                        $s->where('name', '!=', 'archived');
                    })->orWhereNull('status_id');
                });
            }
        }, function ($query) {
            $query->where(function ($q) {
                $q->whereHas('faultItems.status', function ($s) {
                    $s->where('name', '!=', 'archived');
                })->orWhereNull('status_id');
            });
        });

        // Apply employee filter
        $build->when($request->filled('faultItems.employees'), function ($query) use ($request) {
            $employeesIds = json_decode($request->get('employees'));
            if (count($employeesIds) > 0) {
                $query->whereIn('employee_id', $employeesIds);
            }
        });

        // Adding distinct to avoid duplicates (if necessary)
        $build->distinct()->latest();

        // Fetch paginated data (only call paginate once)
        $paginationData = $build->paginate((int)$request->input('count') ?? self::$COUNT);

        return (object)[
            'all' => $paginationData->items(),  // Only fetch the items
            'pagination' => $paginationData // Return paginated result
        ];
    }

    /**
     * @param $request
     * @return mixed
     */
    public function getWorkOrders($request): mixed
    {
        return $this->build()
            ->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
                $dateRange = json_decode($request->get('date_range'), true);
                if (count($dateRange) == 2) {
                    $query->whereBetween('created_at', $dateRange);
                }
            })->when(!empty(json_decode($request->input('branches'))), function ($query) use ($request) {
                $query->whereIn('business_branch_id', json_decode($request->input('branches'), true));
            })
            ->with(['faultItems'])->get()->groupBy('type');
    }

    public function create($data): Model|Builder
    {
        DB::transaction(function () use ($data, &$workOrder) {
            $client = ClientService::create(data_get($data, 'lead.client', []));

            $lead_data = array_merge(data_get($data, 'lead', []), [
                'status_id' => data_get($data, 'lead.status.id'),
                'employee_id' => data_get($data, 'lead.employee.id'),
                'client_id' => $client->id
            ]);

            $lead =  LeadService::query()->updateOrCreate(['id' => data_get($lead_data, 'id')], $lead_data);

            $workOrder = self::build()->create($data + [
                'lead_id' => $lead->id,
                'business_branch_id' => branch()->id,
            ]);


            foreach (data_get($data, 'fault_items', []) as $fault_item) {
                $faultItem = FaultItemService::query()->create($fault_item + [
                        'work_order_id' => $workOrder->id,
                        'client_id' => $client->id,

                    ]);
                $quote = data_get($fault_item, 'quote');
                if($quote){
                    foreach (data_get($quote, 'items') as $quoteItem) {
                       QuoteItemService::query()->create($quoteItem + ['fault_item_id' => $faultItem->id]);
                    }
                }
            }

        });
        return $workOrder->refresh();
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function store(Request $request): mixed
    {
        DB::transaction(function () use ($request, &$workorder) {
            $workorder = $this->handleWorkorder($request);
        });
        return $workorder->refresh();
    }

    /**
     * @param Request $request
     * @return mixed|null
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected function handleItemOrService(Request $request): mixed
    {
        if (is_null($request->input('item_or_service'))) {
            return null;
        }
       return FaultItemService::query()->updateOrCreateFaultItem($request);
    }

    /**
     * @param Request $request
     * @param $workorder
     * @return void
     */
    protected function handleTimeline(Request $request, $workorder): void
    {
        if(!is_null($request->input('timeline'))){
            TimelineService::query()->syncNotesAttachments($request, $workorder);
        }
    }

    /**
     * @param Request $request
     * @return Builder|Model|null
     */
    protected function handleDelivery(Request $request): Model|Builder|null
    {
        if ($request->input('delivery.type') === 'none') {
            return null;
        }
       return DeliveryService::query()->updateOrCreate($request);
    }


    /**
     * @param Request $request
     * @param $workorder
     * @return mixed
     */
    protected function handleQuote(Request $request, $workorder): mixed
    {
        $quote = QuoteService::query()->store($request, $workorder);
        return $quote->refresh();
    }


    /**
     * @param Request $request
     * @return Builder|Model
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    protected function handleWorkorder(Request $request): Model|Builder
    {
        $item = $this->handleItemOrService($request);
        $delivery = $this->handleDelivery($request);

        $workorder =  $this->build()->updateOrCreate(['id' => $request->input('id')], [
           'lead_id' => $request->input('lead.id'),
           'type' => $request->input('type'),
           'status_id' => $request->input('status.id'),
           'employee_id' => $request->input('employee.id'),
           'timer' => $request->input('timer') ?? '00:00:00',
           'timer_status' => $request->input('timer_status') ?? 'idle',
           'leave_time'=> $request->input('leave_time'),
           'checklist'=> json_encode($request->input('checklist')),
           'tasks'=> json_encode($request->input('tasks')),
           'fault_item_id' => $item?->id,
           'delivery_id' => $delivery?->id,
           'order_type_id' => $request->input('order_type_id'),
           'schedule_date' => $request->input('schedule_date'),
           'due_date' => $request->input('due_date'),
           'priority' => $request->input('priority'),
           'duration' => json_encode($request->input('duration')),
           'location' => $request->input('location'),
           'note' => $request->input('note'),
            'evaluation_note' => $request->input('evaluation_note'),
           'pre_checklist' => json_encode($request->input('pre_checklist')),
           'post_checklist' => json_encode($request->input('post_checklist')),
           'dynamic_attributes' => json_encode($request->input('dynamic_attributes')),
           'business_branch_id' => $request->branch,
       ]);

        $quote = $this->handleQuote($request, $workorder);
        $workorder->quote()->save($quote);

        return $workorder->refresh();
    }

    /**
     * @param Request $request
     * @param $workorder
     * @return mixed
     */
    public function handleTimer(Request $request, $workorder): mixed
    {
       return DB::transaction(function () use ($request, $workorder, &$work_order_timer) {
            $timer = $request->input('timer');
            $timerStatus = $request->input('timer_status');
            $leaveTime = $request->input('leave_time');

           if('working' === $timerStatus){
               $work_order_timer = $workorder->workOrderTimers()->create([
                   'start_time' => Carbon::parse($leaveTime),
                   'user_id' => Auth::id(),
                   'business_branch_id' => $request->branch,
               ]);
           }

           if('idle' === $timerStatus){
               $work_order_timer = $workorder->workOrderTimers()->whereNull('end_time')->orderBy('id', 'desc')->first();

               $totalDurationInSeconds = Carbon::parse($leaveTime)->diffInSeconds($work_order_timer->start_time);

               $hoursWorked = gmdate('H:i:s', $totalDurationInSeconds);

               $work_order_timer->update([
                       'end_time' => Carbon::parse($leaveTime),
                       'hours_worked' => $hoursWorked,
                   ]);
               $leaveTime = null;
           }

            $workorder->update([
                'timer' => $timer,
                'timer_status' => $timerStatus,
                'leave_time' => $leaveTime
            ]);

           event(new WorkOrderTimerUpdated($workorder));
//           dd($workorder);
            return $work_order_timer->refresh();
        });
    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public static function getScheduledWorkOrders($request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'employees' => 'required',
        ]);
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $build = UserService::build()->whereHas('business_branch_users', function ($query) use ($request) {
            $query->where('business_branch_id', $request->branch);
        });

        $employeesIds = json_decode($request->input('employees'));
        if ($request->filled('employees') && !empty($employeesIds)) {
            $build->whereIn('id', $employeesIds);
        }

        $employees = $build->with('roles')->get();
        $faultItems = FaultItemService::build()->select('id', 'schedule_date', 'duration', 'employee_id', 'status_id', 'work_order_id')
        ->whereHas('status', function ($query) {
            $query->whereNotIn('name', [WorkOrderStatusEnum::CLOSED->value]);
        })
        ->whereBetween('schedule_date', [$request->start_date, $request->end_date])
        ->with([
            'workOrder.lead.client.clientable',
            'workOrder.lead.client.business',
            'status.status_group'
        ])
        ->get();


        $schedules = EmployeeSchedule::whereBetween('date', [$startDate, $endDate])
            ->get();

        $allDates = collect();

        while ($startDate->inUserTimezone()->lte($endDate->inUserTimezone())) {
            $allDates->push($startDate->format('Y-m-d'));
            $startDate->addDay();
        }

        $groupedFaultItems = $faultItems->groupBy(function ($faultItem) {
            return Carbon::parse($faultItem->schedule_date)->format('Y-m-d');
        });

        $groupedSchedules = $schedules->groupBy('employee_id');
        $responseData = $employees->map(function ($employee) use ($groupedFaultItems, $groupedSchedules, $allDates) {
            return [
                'employee' => UserResource::make($employee),
                'workOrders' => $allDates->map(function ($date) use ($employee, $groupedFaultItems, $groupedSchedules) {
                    $faultItemsForDate = $groupedFaultItems->get($date, collect())->filter(function ($faultItem) use ($employee) {
                        return $faultItem->employee_id == $employee->id;
                    });

                    $scheduleForDate = $groupedSchedules->get($employee->id, collect())->filter(function ($schedule) use ($date) {
                        $scheduleDate = \Illuminate\Support\Carbon::parse($schedule->date);
                        return $scheduleDate->format('Y-m-d') == $date;
                    });

                    return [
                        'date' => $date,
                        'workOrders' => $faultItemsForDate->values(),
                        'schedules' => EmployeeScheduleResource::collection($scheduleForDate->values()),
                    ];
                }),
            ];
        });
        return response()->json(['data' => $responseData]);

    }

    /**
     * @param $workorder
     * @return array
     */
    public static function orderSummary($workorder): array
    {
        $faultItems = $workorder->faultItems->map(function ($faultItem) {
            $quote = $faultItem->quote;
            return [
                'id' => $faultItem->id,
                'registry_breadcrumbs'  => $faultItem->registry_breadcrumbs,
                'subtotal' => (float) $quote?->subtotal ?? 0,
                'discount' => (float) $quote?->discount ?? 0,
                'tax' => (float) $quote?->tax ?? 0,
                'total' => (float) $quote?->total ?? 0,
            ];
        });

        $subtotal = $faultItems->sum('subtotal');
        $discount = $faultItems->sum('discount');
        $tax = $faultItems->sum('tax');
        $total = $faultItems->sum('total');
        $payments = $workorder->payments;
        $on_account = $payments->where('billing_type', 'on_account')->sum('payment_amount');
        $charge = $payments->where('billing_type', 'charge')->sum('payment_amount');
        $deposit = $payments->where('billing_type', 'deposit')->sum('payment_amount');
        $paid = $payments->sum('payment_amount');
        $balance = $total - $paid;
        $client_balance = $workorder?->lead?->client?->clientable?->balance ?? 0;

        return [
            'fault_items' => $faultItems,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
            'payments' => $payments,
            'paid' => $paid,
            'balance' => $balance,
            'on_account' => $on_account,
            'charge' => $charge,
            'deposit' => $deposit,
            'client_balance' => $client_balance
        ];
    }

    /**
     * @param $request
     * @param $workorder
     * @return mixed
     */
    public static function update($request, $workorder): mixed
    {
        if ($request->filled(['display_index', 'status_id'])) {
            DB::transaction(function () use ($request, $workorder) {
                $statusId = $request->status_id;
                $workorderId = $workorder->id;
                $newIndex = $request->display_index;
                $oldIndex = $workorder->display_index;

                if ($oldIndex < $newIndex) {
                    self::build()
                        ->where('status_id', $statusId)
                        ->whereBetween('display_index', [$oldIndex + 1, $newIndex])
                        ->where('id', '!=', $workorderId)
                        ->decrement('display_index');
                }

                elseif ($oldIndex > $newIndex) {
                    self::build()
                        ->where('status_id', $statusId)
                        ->whereBetween('display_index', [$newIndex, $oldIndex - 1])
                        ->where('id', '!=', $workorderId)
                        ->increment('display_index');
                }

                $workorder->update([
                    'display_index' => $newIndex,
                    'status_id' => $statusId
                ]);
            });
        } else {
            $workorder->update($request->all());
        }

        return $workorder->refresh();
    }

}
