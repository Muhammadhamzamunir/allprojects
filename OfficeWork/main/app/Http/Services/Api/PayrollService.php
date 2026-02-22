<?php

namespace App\Http\Services\Api;

use App\Models\Api\Payroll;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
class PayrollService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Payroll::query();
    }

    /**
     * @return PayrollService
     */
    public static function query(): PayrollService
    {
        return new self();
    }

    /**
     * @param $request
     * @return array|Collection
     */
    public static function get($request): Collection|array
    {
        $date = $request->month ? json_decode($request->month) : null;
        $query = self::build()
            ->where('employee_id', $request->input('employee_id'))
            ->when($date && isset($date->month, $date->year), function ($query) use ($date) {
                return $query->whereMonth('created_at', ((int) $date->month + 1))
                    ->whereYear('created_at', $date->year);
            })->when($request->filled('filters'), function ($query) use ($request) {
                $filters = json_decode($request->get('filters'), true);
                $query->where(function($q) use ($filters) {
                    foreach ($filters as $filter) {
                        if (!empty($filter['selected'])) {
                            if ($filter['id'] === 'status'){
                                $q->whereIn('status', $filter['selected']);
                            }
                        }
                    }
                });
            })->with(['employee','commission.commissionable']);

        $payable = abs((clone $query)
            ->where('amount', '>', 0)
            ->sum('amount'));

        $receivable = (clone $query)
            ->where('amount', '<=', 0)
            ->sum('amount');

        $stats = [
            'payable'    => $payable,
            'receivable' => $receivable,
        ];


        return [
            'stats' => $stats,
            'data' => $query->latest()->get(),
        ];
    }

    /**
     * @param $request
     * @return array
     */
    public static function getAllEmployeesPayroll($request): array
    {
        $date = $request->date_range ? json_decode($request->date_range) : null;
        $query = self::build()
            ->where(function ($query) use ($date) {
                if ($date && isset($date->month, $date->year)) {
                    $query->where(function ($q) use ($date) {
                        $q->whereMonth('created_at', ((int)$date->month + 1))
                            ->whereYear('created_at', $date->year);
                    });
                }
                $query->orWhereIn('status', ['unpaid', 'accrued']);
            })
            ->when($request->filled('filters'), function ($query) use ($request) {
                $filters = json_decode($request->get('filters'), true);
                $query->where(function ($q) use ($filters) {
                    foreach ($filters as $filter) {
                        if (!empty($filter['selected'])) {
                            if ($filter['id'] === 'employees') {
                                $q->whereIn('employee_id', (array)$filter['selected']);
                            }
                        }
                    }
                });
            })->with(['employee']);

        $employees = UserService::build()->when($request->filled('filters'), function ($query) use ($request) {
            $filters = json_decode($request->get('filters'), true);
            $query->where(function ($q) use ($filters) {
                foreach ($filters as $filter) {
                    if (!empty($filter['selected'])) {
                        if ($filter['id'] === 'employees') {
                            $q->whereIn('id', (array)$filter['selected']);
                        }
                    }
                }
            });
        })->get();

        $payrolls = $query->get()->groupBy('employee_id');

        $summaries = $employees->map(function ($employee) use ($payrolls, $date) {
            $items = $payrolls->get($employee->id, collect([]));
            $paid = $items->where('status', 'paid');
            $unpaid = $items->filter(function ($item) use ($date) {
                return ($item->created_at->month == ($date->month + 1) && $item->created_at->year == $date->year);
            });
            $unpaid_balance = $items->whereIn('status', ['unpaid', 'accrued'])->filter(function ($item) use ($date) {
                return ($item->created_at->month < ($date->month + 1) && $item->created_at->year <= $date->year);
            });
            $accrued = $items->where('status', 'accrued')->filter(function ($item) use ($date) {
                return ($item->created_at->month == ($date->month + 1) && $item->created_at->year == $date->year);
            });

            $commission = $unpaid->whereNotNull('commission_id')->sum('amount');
            $salary = $unpaid->whereNull('commission_id')->sum('amount');
            return [
                'id' => $employee->client->id,
                'employee' => [
                    'id' => $employee->id,
                    'full_name' => $employee->full_name,
                    'image' => $employee->image,
                    'email' => $employee->email,
                    'name_prefix' => $employee->name_prefix,
                    'role' => $employee->roles->first(),
                ],
                'payrolls' => $items->pluck('id')->toArray(),
                'commission' => $commission ?: 0,
                'salary' => $salary ?: 0,
                'calculated' => ($commission ?: 0) + ($salary ?: 0),
                'accrued' => $accrued->sum('amount'),
                'unpaid_balance' => $unpaid_balance->sum('amount'),
                'paid' => $paid->sum('amount'),

            ];
        })->values()->toArray();
        $page    = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 10);
        $total = count($summaries);
        $offset  = ($page - 1) * $perPage;

        $pagedItems = array_slice($summaries, ($page - 1) * $perPage, $perPage);
        $paginator = new LengthAwarePaginator(
            $pagedItems,  // current page items
            $total,       // total items
            $perPage,     // per page
            $page,        // current page
            [
                'path'  => url()->current(),
                'query' => $request->query(),
            ]
        );
        return [
            'data' => $paginator->items(), // or just $pagedItems
            'meta' => [
                'total'         => $paginator->total(),
                'per_page'      => $paginator->perPage(),
                'current_page'  => $paginator->currentPage(),
                'last_page'     => $paginator->lastPage(),
                'from'          => $paginator->firstItem(),
                'to'            => $paginator->lastItem(),
            ],
        ];
    }

    /**
     * @param $request
     * @param $user
     * @return mixed
     */
    public static function getEmployeePayroll($request, $user): mixed
    {
        $query = self::build()->currentBranch()
            ->where('paid', false)
            ->where('employee_id', $user->id)
            ->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
                $dateRange = json_decode($request->get('date_range'), true);
                if (count($dateRange) == 2) {
                    $query->whereBetween('created_at', $dateRange);
                }
            });

        $payrolls = $query->get();
        return $payrolls->groupBy(function ($item) {
            return $item->created_at->format('Y-m');
        })->map(function ($items, $key) {
            $commission = $items->whereNotNull('commission_id')->sum('amount');
            $salary = $items->whereNull('commission_id')->sum('amount');
            return [
                'month' => Carbon::createFromFormat('Y-m', $key)->format('F Y'),
                'commission' => $commission,
                'salary' => $salary,
                'payable' => $commission + $salary
            ];
        })->values()->toArray();
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$payroll) {
            $payroll = self::build()->create($data);
        });
        return $payroll->refresh();
    }

    /**
     * @param Request $request
     * @return void
     */
    public function accruePayrolls(Request $request): void
    {
        DB::transaction(function () use ($request) {
            self::build()
                ->whereIn('id', $request->input('payrolls', []))
                ->where('status','=', 'unpaid')
                ->update(['status' => 'accrued']);
        });
    }

    /**
     * @param Request $request
     * @return void
     */
    public function payAccrues(Request $request): void
    {
        DB::transaction(function () use ($request) {
            self::build()
                ->whereIn('id', $request->input('payrolls', []))
                ->where('status','=', 'accrued')
                ->update(['status' => 'paid']);
        });
    }
}
