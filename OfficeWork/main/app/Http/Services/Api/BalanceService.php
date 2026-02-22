<?php

namespace App\Http\Services\Api;

use App\Http\Resources\Api\BalanceResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Models\Api\Balance;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class BalanceService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Balance::query();
    }

    /**
     * @return BalanceService
     */
    public static function query(): BalanceService
    {
        return new self();
    }

    /**
     * @param $request
     * @return array
     */
    public static function getBalances($request): array
    {
        $date = $request->month ? json_decode($request->month) : null;

        $client = ClientService::build()->where('id', $request->input('balanceable_id'))->first();

        $query = self::build()
            ->where([
                ['balanceable_id', $client->clientable->id]
            ])->when($date && isset($date->month, $date->year), function ($query) use ($date) {
                return $query->whereMonth('created_at', ((int) $date->month + 1))
                    ->whereYear('created_at', $date->year);
            })->when($request->filled('filters'), function ($query) use ($request) {
                $filters = json_decode($request->get('filters'), true);
                $query->where(function($q) use ($filters) {
                    foreach ($filters as $filter) {
                        if (!empty($filter['selected'])) {
                            if ($filter['id'] === 'status'){
                                if (count($filter['selected']) === 1) {
                                    $q->where('paid', in_array('paid', $filter['selected']) ? 1 : 0);
                                }
                            }
                        }
                    }
                });
            });

        $receivable = (clone $query)
            ->where('amount', '>', 0)
            ->sum('amount');

        $payable = abs((clone $query)
            ->where('amount', '<=', 0)
            ->sum('amount'));

        $stats = [
            'total' => $receivable - $payable,
            'payable'    => $payable,
            'receivable' => $receivable,
        ];


        $data = $query->latest()->get();

        $preferences =  UserTablePreferenceService::get('balances');
        return [
            'stats' => $stats,
            'data' => BalanceResource::collection($data),
            'preferences' => $preferences ? UserTablePreferenceResource::make($preferences) : [],
        ];
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function get($request): mixed
    {
        $balances = self::build()
            ->where('paid', false)
            ->when($request->filled('query'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $searchTerm = $request->input('query');

                    $query->orWhereHas('balanceable', function ($query) use ($searchTerm) {
                            $query->where('first_name', 'like', '%'.$searchTerm.'%')
                                ->orWhere('last_name', 'like', '%'.$searchTerm.'%')
                                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%'.$searchTerm.'%']);
                        });
                });
            })->when($request->filled('filters'), function ($query) use ($request) {
                $filters = json_decode($request->get('filters'));
                if (is_array($filters)) {
                    foreach ($filters as $filter) {
                        if (!empty($filter->selected)) {
                            if ($filter->id === 'type') {
                                $query->whereHas('balanceable', function ($q) use ($filter) {
                                    $q->whereHas('client', function ($subQ) use ($filter) {
                                        $subQ->whereIn('type', $filter->selected);
                                    });
                                });
                            }
                            else if ($filter->id === 'branches') {
                                $query->whereIn('business_branch_id', $filter->selected);
                            }
                        }
                    }
                }
            })
            ->with([
                'balanceable.client.clientable',
                'balanceable.client.business',
            ])
            ->latest()
            ->get();

        $grouped = $balances->groupBy('balanceable.id')->map(function ($group) {
            $payable = $group->sum(function ($item) {
                return min($item->amount, 0);
            });
            $receivable = $group->sum(function ($item) {
                return max($item->amount, 0);
            });

            $total_balance = $group->sum('amount');
            $balanceable = $group->first()?->balanceable;

            return [
                'balanceable'   => $balanceable,
                'payable'       => $payable,
                'receivable'    => $receivable,
                'total_balance' => $total_balance,
                'details'       => $group,
            ];
        });

        $results = $grouped->values();

        $page = $request->get('page', 1);
        $perPage = 10;

        return new LengthAwarePaginator(
            $results->slice(($page - 1) * $perPage, $perPage)->all(),
            $results->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }
}
