<?php

namespace App\Http\Services\Api;

use App\Models\Api\Accessory;
use App\Models\Api\Transaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Transaction::query();
    }

    /**
     * @return TransactionService
     */
    public static function query(): TransactionService
    {
        return new self();
    }



    public static function get($request)
    {
        $build = self::build();

        $build->when($request->filled('query'), function($query) use ($request) {
            $searchTerm = $request->input('query');
            $query->where(function($q) use ($searchTerm) {
                $q->orWhereRaw("LOWER(JSON_UNQUOTE(metadata->'$.action')) like ?", ['%' . strtolower($searchTerm) . '%'])
                    ->orWhereRaw("LOWER(JSON_UNQUOTE(metadata->'$.description')) like ?", ['%' . strtolower($searchTerm) . '%'])
                    ->orWhereRaw("LOWER(JSON_UNQUOTE(metadata->'$.payment_method')) like ?", ['%' . strtolower($searchTerm) . '%']);
            });
        })->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        })->when($request->filled('filters'), function ($query) use ($request) {
            $filters = json_decode($request->get('filters'), true);
            $query->where(function($q) use ($filters) {
                foreach ($filters as $filter) {
                    if (!empty($filter['selected'])) {
                        if ($filter['id'] === 'branches') {
                            // Handle branches filter separately for business_branch_id column
                            $q->whereIn('business_branch_id', (array) $filter['selected']);
                        } else {
                            // Group all selected values for this filter field (JSON metadata)
                            $q->where(function ($subQuery) use ($filter) {
                                foreach ($filter['selected'] as $selectedValue) {
                                    $subQuery->orWhereRaw(
                                        "LOWER(JSON_UNQUOTE(metadata->'$.{$filter['id']}')) LIKE ?",
                                        ['%' . strtolower($selectedValue) . '%']
                                    );
                                }
                            });
                        }
                    }
                }
            });
        });

        // If the stats flag is present, join the pivot and payment_methods tables
        if ($request->input('stats')) {
            // Build a base query applying any date range filter.
            // Total income, expense, and balance sums from filtered transactions.
            $totalIncome  = (clone $build)->sum('income');
            $totalExpense = (clone $build)->sum('expense');
            $totalBalance = max((clone $build)->sum('balance'), 0);

            // If you need detailed records, get them from your build query.
            $records = $build->latest()->paginate((int) $request->input('count', self::$COUNT));


            return [
                'stats' => [
                    'total'    => ($totalIncome - $totalExpense) + $totalBalance,
                    'income'    => $totalIncome,
                    'expense'   => $totalExpense,
                    'balance (Outstanding)' => $totalBalance,
                ],
                'data' => $records,
            ];
        }

        return $build->latest()->get();
    }
}
