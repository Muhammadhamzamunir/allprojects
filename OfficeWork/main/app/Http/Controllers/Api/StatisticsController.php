<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\Api\CustomerQuoteService;
use App\Http\Services\Api\InvoiceService;
use App\Http\Services\Api\PaymentService;
use App\Http\Services\Api\RegistryService;
use App\Http\Services\Api\UserService;
use App\Http\Services\Api\WorkOrderService;
use App\Http\Services\Database\LeadService;
use App\Http\Services\Database\SaleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function __invoke(Request $request): JsonResponse
    {
        $all = WorkOrderService::query()->getWorkOrders($request);

        $workOrders = $all['Workorder'] ?? [];
        $estimates = CustomerQuoteService::getCustomerQuotesToDate($request);
        $leads = LeadService::get($request)->all ?? [];
        $payments = PaymentService::query()->getPaymentsFromRange($request);
        $sales = SaleService::query()->getSales($request);
        $invoices = InvoiceService::query()->getFromRange($request);

        return new JsonResponse([
            'totals' => $this->paymentsStats($payments),
            'estimates_by_status' => $this->estimateStatusCounts($estimates, ['new', 'pending', 'completed', 'closed']),
            'work_orders_by_status' => $this->workorderStatusCounts($workOrders,  ['new', 'in progress', 'pending', 'completed']),
            'leads_by_status' => $this->statusCounts($leads, ['new', 'pending', 'won', 'lost']),
            'invoices_by_status' => $this->statusCounts($invoices, ['new', 'pending', 'paid', 'cancelled']),
            'top_order_directories' => $this->topOrderDirectories($workOrders),
            'top_employees_orders' => $this->topEmployeesOrders($workOrders),
            'top_sale_items' => $this->topSalesItems($sales),
            'order_types' => $this->orderTypes($workOrders),
            'task_types' => $this->taskTypes($workOrders),
            'yearly_revenue' => $this->yearlyRevenue(),
        ]);
    }


    /**
     * @param $sales
     * @return mixed
     */
    protected function topSalesItems($sales): mixed
    {
        $allItems = $sales
            ->pluck('quote.quoteItems')
            ->flatten(1);

        $grouped = $allItems->where('category', '=', 'product')->groupBy('name');

        $sorted = $grouped->sortByDesc(function($items) {
            return $items->sum('quantity');
        });

        return $sorted
            ->take(10)
            ->mapWithKeys(fn($items, $key) => [
                $key => $items->sum('quantity'),
            ])
            ->toArray();
    }

      /**
     * @param $model
     * @param $statuses
     * @return array
     */
    protected function estimateStatusCounts($model, $statuses): array
    {
        $statusStats = [];
        foreach ($statuses as $status) {
            $statusStats[$status] = [
                'count' => 0,
                'amount' => 0,
            ];
        }

        if (empty($model)) return $statusStats;

        $collection = $model instanceof Collection ? $model : collect($model);

        $statusData = $collection->map(function ($estimate) {
            return [
                'status' => strtolower(optional($estimate->status->status_group)->name ?? 'unknown'),
                'amount' => $estimate->amount ?? 0,
            ];
        })->filter(fn($item) => in_array($item['status'], ['new', 'in progress', 'completed', 'pending']));

        // Group and calculate
        $grouped = $statusData->groupBy('status');

        foreach ($grouped as $status => $items) {
            if (isset($statusStats[$status])) {
                $statusStats[$status]['count'] = $items->count();
                $statusStats[$status]['amount'] = $items->sum('amount');
            }
        }

        return $statusStats;
    }



    /**
     * @param $model
     * @param $statuses
     * @return array
     */
    protected function workorderStatusCounts($model, $statuses): array
    {
        $statusesCounts = array_fill_keys($statuses, 0);
        if (empty($model)) return $statusesCounts;

        $collection = $model instanceof Collection ? $model : collect($model);

        // Safely flatten fault item statuses
        $faultItemStatuses = $collection->flatMap(function ($workorder) {
            if (empty($workorder->faultItems)) {
                return []; // no fault items in this workorder
            }

            return collect($workorder->faultItems)
                ->pluck('status.status_group.name')
                ->filter(); // remove nulls
        });

        $actualStatusCounts = $faultItemStatuses
            ->groupBy(fn($status) => strtolower($status))
            ->map->count();

        foreach ($actualStatusCounts as $type => $count) {
            if (array_key_exists($type, $statusesCounts)) {
                $statusesCounts[$type] = $count;
            }
        }

        return $statusesCounts;
    }

     /**
     * @param $model
     * @param $statuses
     * @return array
     */
    protected function statusCounts($model, $statuses): array
    {
        $statusesCounts = array_fill_keys($statuses, 0);
        if(empty($model)) return $statusesCounts;

        $collection = $model instanceof Collection ? $model : collect($model);

        $actualOrderTypeCounts = $collection
            ->groupBy('status.status_group.name')
            ->map->count();

        foreach ($actualOrderTypeCounts as $type => $count) {
            if (array_key_exists(strtolower($type), $statusesCounts)) {
                $statusesCounts[strtolower($type)] = $count;
            }
        }

        return $statusesCounts;
    }


    /**
     * @param $payments
     * @return array[]
     */
    protected function paymentsStats($payments): array
    {
        $workOrderPayments = $payments->filter(function ($payment) {
            return !is_null($payment->work_order_id);
        });

        $salePayments = $payments->filter(function ($payment) {
            return !is_null($payment->sale_id);
        });

        $workOrderRevenue = $workOrderPayments->sum('payment_amount');
        $workOrderCount = $workOrderPayments->count();
        $workOrderGrossProfit = $workOrderPayments->sum(function ($payment) {
            if (!$payment->relationLoaded('work_order')) {
                $payment->load('work_order.faultItems.quote');
            }
            if (!$payment->work_order) {
                return 0;
            }
            return $payment->work_order->faultItems->sum(function ($fi) {
                return optional($fi->quote)->profit ?? 0;
            });
        });

        $saleRevenue = $salePayments->sum('payment_amount');
        $saleCount = $salePayments->count();


        return [
            'work_order' =>  [
                'revenue' => $workOrderRevenue,
                'count' => $workOrderCount,
            ],
            'sale' =>  [
                'revenue' => $saleRevenue,
                'count' => $saleCount,
            ],
            'total' =>  [
                'revenue' => $workOrderRevenue + $saleRevenue,
                'count' => $workOrderCount + $saleCount,
            ],
            'profit' => [
                'revenue' => $workOrderGrossProfit,
            ]
        ];
    }

    /**
     * @param $workOrders
     * @return array
     */
    protected function topOrderDirectories($workOrders): array
    {
        if (empty($workOrders)) {
            return ['labels' => [], 'datasets' => []];
        }

        $collection = $workOrders instanceof Collection ? $workOrders : collect($workOrders);

        // Step 1: Get top 5 directory groups from ALL fault items
        $topDirectories = $collection->flatMap(function ($workOrder) {
            if (empty($workOrder->faultItems)) return [];

            return collect($workOrder->faultItems)
                ->flatMap(function ($faultItem) {
                    if (!isset($faultItem->registry_breadcrumbs)) return [];
                    $directories = $faultItem->registry_breadcrumbs;

                    if (empty($directories)) return [];

                    return collect($directories)
                        ->where('type', 'group')
                        ->pluck('name');
                });
        })
        ->countBy()
        ->sortByDesc(fn($count) => $count)
        ->take(5);

        $labels = $topDirectories->keys()->toArray();
        $brandCounts = [];

        // Step 2: Count brand occurrences within each top directory group
        $collection->each(function ($workOrder) use (&$brandCounts, $labels) {
            if (empty($workOrder->faultItems)) return;

            collect($workOrder->faultItems)->each(function ($faultItem) use (&$brandCounts, $labels) {
                if (!isset($faultItem->registry_breadcrumbs)) return;
                $directories = $faultItem->registry_breadcrumbs;
                if (count($directories) < 2) return;

                $group = $directories[0];
                $brand = $directories[1];

                if (isset($group['name']) && in_array($group['name'], $labels)) {

                    $groupName = $group['name'];
                    $brandName = $brand['name'] ?? 'Unknown';

                    $brandCounts[$groupName][$brandName] = ($brandCounts[$groupName][$brandName] ?? 0) + 1;
                }
            });
        });

        // Step 3: Prepare datasets for chart visualization
        $datasets = [];
        foreach ($brandCounts as $groupName => $brands) {
            $topBrands = collect($brands)->sortByDesc(fn($count) => $count)->take(5);

            foreach ($topBrands as $brand => $count) {
                if (!isset($datasets[$brand])) {
                    $datasets[$brand] = [
                        'label' => $brand,
                        'data' => array_fill(0, count($labels), 0),
                    ];
                }

                $index = array_search($groupName, $labels);
                if ($index !== false) {
                    $datasets[$brand]['data'][$index] = $count;
                }
            }
        }

        return [
            'labels' => $labels,
            'datasets' => array_values($datasets),
        ];
    }


    /**
     * @param $workOrders
     * @return array
     */
    protected function topEmployeesOrders($workOrders): array
    {
        $statuses = ['new', 'in progress', 'completed', 'pending'];

        $requestBranches = request()->branches ? json_decode(request()->branches, true) : [];

        // Get all employees in the selected/current branch
        $employees = UserService::build()
            ->whereHas('business_branch_users', function ($query) use ($requestBranches) {
                if (!empty($requestBranches)) {
                    $query->whereIn('business_branch_id', $requestBranches);
                } else {
                    $branchId = app('branch')->id ?? request()->branch;
                    $query->where('business_branch_id', $branchId);
                }
            })
            ->get()
            ->pluck('full_name');

        // Return empty if no work orders
        if (empty($workOrders)) {
            $emptyStats = [];
            foreach ($employees as $employeeName) {
                $emptyStats[$employeeName] = array_fill_keys($statuses, 0);
            }
            return $emptyStats;
        }

        // Collect all fault items across all work orders
        $faultItems = collect($workOrders)
            ->flatMap(fn($workOrder) => $workOrder->faultItems ?? []);

        // Group fault items by their employee
        $employeeWorkOrderStats = $faultItems
            ->filter(fn($faultItem) => !empty($faultItem->employee))
            ->groupBy(fn($faultItem) => $faultItem->employee->full_name ?? 'Unknown')
            ->mapWithKeys(function ($faultItems, $employeeName) use ($statuses) {
                $statusCounts = array_fill_keys($statuses, 0);

                // Collect and count statuses for this employee
                $actualStatusCounts = collect($faultItems)
                    ->pluck('status.status_group.name')
                    ->filter()
                    ->groupBy(fn($status) => strtolower($status))
                    ->map->count();

                foreach ($actualStatusCounts as $status => $count) {
                    if (array_key_exists($status, $statusCounts)) {
                        $statusCounts[$status] = $count;
                    }
                }

                return [$employeeName => $statusCounts];
            });

        // Add any missing employees with 0s
        foreach ($employees as $employeeName) {
            if (!isset($employeeWorkOrderStats[$employeeName])) {
                $employeeWorkOrderStats[$employeeName] = array_fill_keys($statuses, 0);
            }
        }

        return $employeeWorkOrderStats->toArray();
    }


    /**
     * @param $workOrders
     * @return array
     */
    protected function orderTypes($workOrders): array
    {
        if (empty($workOrders)) {
            return [];
        }

        $collection = $workOrders instanceof Collection ? $workOrders : collect($workOrders);

        // Flatten all fault item order types across all work orders
        $orderTypes = $collection->flatMap(function ($workOrder) {
            if (empty($workOrder->faultItems)) return [];

            return collect($workOrder->faultItems)
                ->filter(fn($item) => !empty($item->workorder->orderType))
                ->pluck('workorder.orderType.name');
        });

        return $orderTypes->countBy()->all();
    }


    /**
     * @param $workOrders
     * @return array
     */
    protected function taskTypes($workOrders): array
    {
        if(empty($workOrders)) return [];
        $workOrders = $workOrders->whereNotNull('fault_item.task_type');
        return $workOrders->pluck('fault_item.task_type.name')->countBy()->all();
    }

    /**
     * @return array
     */
    protected function yearlyRevenue(): array
    {
        $currentDate = Carbon::now();
        $lastYearDate = Carbon::now()->subYear()->startOfMonth();

        $monthsArray = collect();
        for ($i = 0; $i < 12; $i++) {
            $monthsArray->push(Carbon::now()->subMonths($i)->format('M'));
        }
        $monthsArray = $monthsArray->reverse();

        $monthsSQL = $monthsArray->map(fn($month) => "SELECT '$month' as month")->join(' UNION ALL ');

        $paymentsSubquery = DB::table('payments')
            ->selectRaw("DATE_FORMAT(created_at, '%b') as month,
                     SUM(payment_amount) as total_amount,
                     SUM(CASE WHEN sale_id IS NOT NULL THEN payment_amount ELSE 0 END) as sale,
                     SUM(CASE WHEN work_order_id IS NOT NULL THEN payment_amount ELSE 0 END) as workorder")
            ->whereBetween('created_at', [$lastYearDate, $currentDate]);

        $requestBranches = request()->branches ? json_decode(request()->branches, true) : [];
        if (!empty($requestBranches)) {
            $paymentsSubquery->whereIn('business_branch_id', $requestBranches);
        } else {
            $branchId = $branchId ?? (app('branch')->id ?? request()->branch);
            if ($branchId) {
                $paymentsSubquery->where('business_branch_id', $branchId);
            }
        }

        $paymentsSubquery->groupBy(DB::raw("DATE_FORMAT(created_at, '%b')"));

        $payments = DB::table(DB::raw("($monthsSQL) as months"))
            ->leftJoin(DB::raw('(' . $paymentsSubquery->toSql() . ') as payments'), 'months.month', '=', 'payments.month')
            ->mergeBindings($paymentsSubquery)
            ->selectRaw('months.month,
             COALESCE(payments.total_amount, 0) as total_amount,
             COALESCE(payments.sale, 0) as sale,
             COALESCE(payments.workorder, 0) as workorder')
            ->orderByRaw('FIELD(months.month, ' . $monthsArray->map(fn($month) => "'$month'")->join(', ') . ')')
            ->get();

        return [
            'labels'      => $payments->pluck('month')->all(),
            'total'       => $payments->pluck('total_amount')->all(),
            'sale'        => $payments->pluck('sale')->all(),
            'work_order'  => $payments->pluck('workorder')->all(),
        ];

    }
}
