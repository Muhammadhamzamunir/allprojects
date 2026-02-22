<?php

namespace App\Http\Services\Database;

use App\Http\Services\Api\ClientService;
use App\Http\Services\Api\QuoteItemService;
use App\Http\Services\Api\StatusService;
use App\Models\Admin\Sale;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HigherOrderWhenProxy;

class SaleService
{

    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Sale::query();
    }

    /**
     * @return SaleService
     */
    public static function query(): SaleService
    {
        return new self();
    }

    /**
     * @param $request
     * @return LengthAwarePaginator
     */
    public static function getAll($request): LengthAwarePaginator
    {
        $build = self::build();
        $build->when($request->filled('query'), function($query) use ($request) {
            $searchTerm = $request->input('query');
            $query->where(function($q) use ($searchTerm) {
                $q->where('uid', 'like', '%'.$searchTerm.'%')->orWhere('status', 'like', '%'.$searchTerm.'%')
                    ->orWhereHas('lead.customer', function ($query) use ($searchTerm) {
                        $query->where('first_name', 'like', '%'.$searchTerm.'%')
                            ->orWhere('last_name', 'like', '%'.$searchTerm.'%')
                            ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%'.$searchTerm.'%'])
                            ->orWhere('email', 'like', '%'.$searchTerm.'%')
                            ->orWhere('business_name', 'like', '%'.$searchTerm.'%')
                            ->orWhere('phone', 'like', '%'.$searchTerm.'%')
                            ->orWhere('type', 'like', '%'.$searchTerm.'%');
                    })->orWhereHas('payments.transactionRegister', function ($query) use ($searchTerm) {
                        $query->where('payment_method', 'like', '%'.$searchTerm.'%')
                         ->orwhere('billing_type', 'like', '%'.$searchTerm.'%')
                            ->orwhere('payment_amount', 'like', '%'.$searchTerm.'%')
                            ->orwhere('name', 'like', '%'.$searchTerm.'%');
                    });
            });
        })->when($request->filled('date_range'), function ($query) use ($request) {
            $dateRange = json_decode($request->input('date_range'), true);
            if (is_array($dateRange) && count($dateRange) === 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        })->when($request->filled('filters'), function ($query) use ($request) {
            $filters = json_decode($request->get('filters'), true);
            if (!is_array($filters)) {
                return;
            }

            $query->where(function ($q) use ($filters) {
                foreach ($filters as $filter) {
                    if (empty($filter['selected'])) {
                        continue;
                    }
                    if ($filter['id'] === 'branches') {
                        $q->whereIn('business_branch_id', (array) $filter['selected']);
                    } elseif ($filter['id'] === 'payment_method') {
                        $selected = (array) $filter['selected'];
                        $hasAccount = in_array('account', $selected);

                        if (count($selected) === 1 && $hasAccount) {
                            $q->whereDoesntHave('payments');
                        } elseif ($hasAccount) {
                            $q->where(function ($q) use ($selected) {
                                $q->whereDoesntHave('payments')
                                    ->orWhereHas('payments', fn ($q) => $q->whereIn('payment_method', $selected));
                            });
                        } else {
                            $q->whereHas('payments', fn ($q) => $q->whereIn('payment_method', $selected));
                        }
                    }
                }
            });
        })->with(['payments.transactionRegister', 'status.status_group']);

        return $build->latest()->paginate((int) $request->input('count', self::$COUNT));
    }

    /**
     * @param $request
     * @return array|Builder[]|Collection|HigherOrderWhenProxy[]
     */
    public function getSales($request): Collection|array
    {
        return self::build()
            ->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
                $dateRange = json_decode($request->get('date_range'), true);
                if (count($dateRange) == 2) {
                    $query->whereBetween('created_at', $dateRange);
                }
            })->when(!empty(json_decode($request->input('branches'))), function ($query) use ($request) {
                $query->whereIn('business_branch_id', json_decode($request->input('branches'), true));
            })
            ->with(['quote.quoteItems'])->get();
    }


    /**
     * @param $id
     * @return Model|Builder|null
     */
    public function getSale($id): Model|Builder|null
    {
        return self::build()->where('id', $id)->first();
    }

    public function create($data)
    {
        $lead = null;
        if(data_get($data, 'lead.client')){
            $client = ClientService::create(data_get($data, 'lead.client', []));
            $lead_data = array_merge(data_get($data, 'lead', []), [
                'status_id' => data_get($data, 'lead.status.id'),
                'employee_id' => data_get($data, 'lead.employee.id'),
                'client_id' => $client->id
            ]);
    
            $lead =  LeadService::query()->updateOrCreate(['id' => data_get($lead_data, 'id')], $lead_data);
        }



        $status = StatusService::find('sale', $data['status']);

        $sale = self::build()->create([
            'status_id' => $status->id,
            'lead_id' => $lead?->id,
            'business_branch_id' => branch()->id,
        ]);

        $quote = data_get($data, 'quote');
        if($quote){
            foreach (data_get($quote, 'items') as $quoteItem) {
               QuoteItemService::query()->create($quoteItem + ['sale_id' => $sale->id, 'inventory_item_id' => data_get($quoteItem, 'inventory_item.id')]);
            }
        }

        return $sale->refresh();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function revenue($request): mixed
    {
        $branches_array = explode(',', $request->branch);
        $sales = self::build()->whereIn('business_branch_id', $branches_array)->when($request->start, function ($query) use($request) {
            return $query->whereBetween('created_at' , [Carbon::parse($request->start)->toDateTimeString() , Carbon::parse($request->end)->toDateTimeString()]);
        })->with('payment')->get();

        return $sales->map(function ($sale){
            return $sale->payment?->sum('payment_amount') ?? 0.0;
        })->sum();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function revenueByMonth($request): mixed
    {
        $branches_array = explode(',', $request->branch);
        return self::build()->whereIn('business_branch_id', $branches_array)->whereYear('created_at', Carbon::parse($request->start)->year)->get()->groupBy(function($val) {
            return $val->created_at->format('m');
        })->map(function ($sales){
            return $sales->map(function ($sale){
               return $sale->payment?->sum('payment_amount') ?? 0.0;
            })->sum();
        });
    }

}
