<?php

namespace App\Http\Services\Api;

use App\Facades\Helper;
use App\Models\Admin\Delivery;
use App\Models\Admin\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Payment::query();
    }

    /**
     * @return PaymentService
     */
    public static function query(): PaymentService
    {
        return new self();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function getPayments($request): mixed
    {
        $build = self::build()->currentBranch();

        $build->where('payment_method', '!=', 'on account')
        ->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        })->when($request->filled('query'), function($query) use ($request) {
                $searchTerm = $request->input('query');
                $query->where('status', 'like', '%'.$searchTerm.'%')
                    ->orWhere('payment_method', 'like', '%'.$searchTerm.'%')
                    ->orWhere('payment_amount', 'like', '%'.$searchTerm.'%')
                    ->orWhere('total_amount', 'like', '%'.$searchTerm.'%')
                    ->orWhere('total_amount', 'like', '%'.$searchTerm.'%')
                    ->orWhereHas('customer', function ($query) use($request, $searchTerm) {
                        $query->where('first_name', 'like', '%'.$searchTerm.'%')
                            ->orWhere('last_name', 'like', '%'.$searchTerm.'%')
                            ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', '%'.$searchTerm.'%')
                            ->orWhere('email', 'like', '%'.$searchTerm.'%')
                            ->orWhere('business_name', 'like', '%'.$searchTerm.'%');
                    })->orWhereHas('transactions', function ($query) use($request, $searchTerm) {
                        $query->where(function($q) use ($searchTerm) {
                            $q->orWhereRaw("LOWER(JSON_UNQUOTE(metadata->'$.action')) like ?", ['%' . strtolower($searchTerm) . '%'])
                                ->orWhereRaw("LOWER(JSON_UNQUOTE(metadata->'$.description')) like ?", ['%' . strtolower($searchTerm) . '%']);
                        });
                    });
        })->when($request->filled('filters'), function($query) use ($request) {
                $filters = json_decode($request->get('filters'), true);
                if (is_array($filters)) {
                    foreach ($filters as $filter) {
                        if (!empty($filter['selected'])) {
                            if ($filter['id'] === 'branches') {
                                $query->whereIn('business_branch_id', $filter['selected']);
                            }else {
                                $query->whereIn($filter['id'], $filter['selected']);
                            }
                        }
                    }
                }
        })->with([
            'client.clientable',
            'client.business',
        ]);
        // If the stats flag is present, join the pivot and payment_methods tables
        if ($request->input('stats')) {
            $stats = DB::table('payments as p')
                ->join('payment_payment_methods as ppm', 'p.id', '=', 'ppm.payment_id')
                ->join('payment_methods as pm', 'pm.id', '=', 'ppm.payment_method_id')
                ->when(!empty(json_decode($request->input('date_range'))), function ($query) use ($request) {
                    $dateRange = json_decode($request->get('date_range'), true);
                    if (count($dateRange) === 2) {
                        $query->whereBetween('p.created_at', $dateRange);
                    }
                })
                // Remove any JSON metadata filters since payments don't have a metadata column.
                ->selectRaw("
                            LOWER(TRIM(pm.name)) AS payment_method,
                            SUM(
                                CASE
                                    WHEN LOWER(TRIM(pm.name)) = 'on account' AND p.status = 'un paid'
                                        THEN p.payment_amount
                                    WHEN LOWER(TRIM(pm.name)) <> 'on account'
                                        THEN p.payment_amount
                                    ELSE 0
                                END
                            ) AS total_amount
                        ")
                ->groupBy('payment_method')
                ->orderByDesc('total_amount')
                ->get();

            // Aggregate into our desired buckets.
            $cash      = 0;
            $nonCash   = 0;

            foreach ($stats as $stat) {
                $method = strtolower(trim($stat->payment_method));
                if ($method === 'cash') {
                    $cash += $stat->total_amount;
                } else {
                    // Any payment method that is not 'cash' or 'on account' is considered non-cash.
                    $nonCash += $stat->total_amount;
                }
            }
            $total = $cash + $nonCash;

            return [
                'stats' => [
                    'total'      => $total,
                    'cash'       => $cash,
                    'non cash'   => $nonCash,
                    'processing fee' => 0.0,
                ],
                // Assuming $build is your base query builder for payments
                'data' => $build->latest()->paginate((int) $request->input('count', self::$COUNT))
            ];
        }
        return $build->latest()->paginate((int) $request->input('count', self::$COUNT));
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function getPaymentsFromRange($request): mixed
    {
        return self::build()->currentBranch()
            ->when(!empty(json_decode($request->input('date_range'))), function ($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        })->get();
    }
}
