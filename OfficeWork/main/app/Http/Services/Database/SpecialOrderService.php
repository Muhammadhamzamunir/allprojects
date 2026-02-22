<?php

namespace App\Http\Services\Database;

use App\Enums\InventoryStatusEnum;
use App\Models\Admin\PurchaseOrder;
use App\Models\Admin\PurchaseOrderItem;
use App\Models\Admin\SpecialOrder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SpecialOrderService
{

    public static int $COUNT = 10;


    /**
     * @return Builder
     */
    public static function build(): \Illuminate\Database\Eloquent\Builder
    {
        return  SpecialOrder::query();
    }

    /**
     * @return SpecialOrderService
     */
    public static function query(): SpecialOrderService
    {
        return new self();
    }

    /**
     * @param $request
     * @return LengthAwarePaginator
     */
    public function get($request): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $build = self::build();
        $build->when(!empty(json_decode($request->input('date_range'))), function ($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        });

        $build->when($request->filled('filters'), function ($query) use ($request) {
            $filters = json_decode($request->get('filters'), true);
            if (is_array($filters)) {
                $query->where(function ($query) use ($filters) {
                    foreach ($filters as $filter) {
                        if (!empty($filter['selected'])) {
                             if ($filter['id'] === 'branches') {
                                $query->whereIn('business_branch_id', $filter['selected']);
                            }else {
                                 $query->whereIn($filter['id'], $filter['selected']);
                            }
                        }
                    }
                });
            }
        });

        $build->when($request->filled('query'), function ($query) use ($request) {
            $query->where(function ($query) use ($request) {
                $query->where('uid', 'like', '%' . $request->input('query') . '%')
                    ->orWhere('status', 'like', '%' . $request->input('query') . '%')
                    ->orWhere('qty', 'like', '%' . $request->input('query') . '%')
                    ->orWhereHas('purchase_order_item.purchase_order', function ($query) use ($request) {
                        $query->where('uid', 'like', '%' . $request->input('query') . '%');
                    })
                    ->orWhereHas('inventory_item.inventory', function ($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->input('query') . '%');
                    })->orWhereHas('quote_item.quote.quotable', function ($query) use ($request) {
                        $query->where('uid', 'like', '%' . $request->input('query') . '%');
                    })->orWhereHas('quote_item.quote', function ($query) use ($request) {
                        $query->whereHasMorph(
                            'quotable',
                            ['App\Models\Admin\Sale', 'App\Models\Admin\WorkOrder'],
                            function ($query) use ($request) {
                                $query->where('uid', 'like', '%' . $request->input('query') . '%')
                                    ->orWhereHas('lead.customer', function ($query) use ($request) {
                                        $query->where('first_name', 'like', '%' . $request->input('query') . '%')
                                            ->orWhere('last_name', 'like', '%' . $request->input('query') . '%')
                                            ->orWhere('email', 'like', '%' . $request->input('query') . '%')
                                            ->orWhere('uid', 'like', '%' . $request->input('query') . '%');
                                    });
                            }
                        );
                    });
            });
        });
        return $build->with([
            'inventory_item.inventory',
            'quote_item.quote.quotable.lead.client.clientable',
            'quote_item.quote.quotable.lead.client.business',
            'purchase_order_item.purchase_order'
        ])->latest()->paginate((int)$request->input('count', self::$COUNT));

//        return (object)[
//            'all' => $build->clone()->get(),
//            'pagination' => $build->latest()->paginate((int)$request->input('count') ?? self::$COUNT)
//        ];
//        $query = $this->query()->currentBranch()->with('inventory_item.branch_inventory')->latest();
//        if($request->has('count')){
//           return $query->paginate((int)$request->input('count') ?? self::$COUNT);
//        }
//        return $query->get();
    }
}
