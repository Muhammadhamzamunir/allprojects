<?php

namespace App\Http\Services\Api;

use App\Models\Admin\PurchaseOrder;
use App\Models\Api\Expense;
use App\Models\Api\Payroll;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ExpenseService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Expense::query();
    }

    /**
     * @return ExpenseService
     */
    public static function query(): ExpenseService
    {
        return new self();
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public static function get(Request $request): LengthAwarePaginator
    {
        return self::build()
            ->whereNotIn('payment_method', ['due_to_balance'])
            ->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
                $dateRange = json_decode($request->get('date_range'), true);
                if (count($dateRange) == 2) {
                    $query->whereBetween('created_at', $dateRange);
                }
            })
            ->when(!empty($request->input('query')), function($query) use ($request) {
                $searchTerm = $request->input('query');
                $query->whereHas('client.clientable', function ($q) use ($searchTerm) {
                    $q->where('first_name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('last_name', 'like', '%' . $searchTerm . '%')
                        ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%' . $searchTerm . '%'])
                        ->orWhere('email', 'like', '%' . $searchTerm . '%')
                        ->orWhere('phone', 'like', '%' . $searchTerm . '%');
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
            })
            ->with([
                'client.clientable',
                'client.business',
                'referenceable',
            ])
            ->latest()
            ->paginate((int) $request->input('count', self::$COUNT));
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$expense) {
            $client = ClientService::build()->find(data_get($data, 'client.id'));

            $referenceable_id = null;
            $referenceable_type = null;
            $reference_id = data_get($data, 'reference_id');

            if($reference_id){
                if('purchase_order' === data_get($data, 'reference_type')){
                    $purchaseOrder = PurchaseOrder::find($reference_id);
                    if(!is_null($purchaseOrder)){
                        $referenceable_id = $purchaseOrder->id;
                        $referenceable_type = get_class($purchaseOrder);

                        $purchaseOrder->payment_status = 'paid';
                        $purchaseOrder->save();
                    }
                }
            }

            $data = array_merge($data, [
                'client_id' => $client->id,
                'referenceable_id' => $referenceable_id,
                'referenceable_type' => $referenceable_type
            ]);

            $expense = self::build()->create($data);

            $balances = data_get($data, 'balances');
            if($balances){
                foreach ($balances as $balance) {
                    $payroll = PayrollService::build()->find($balance);
                    $payroll->paid = true;
                    $payroll->save();
                }
            }
        });

        return $expense->refresh();
    }
}
