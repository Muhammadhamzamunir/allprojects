<?php

namespace App\Http\Services\Api;

use App\Facades\Helper;
use App\Http\Services\Database\InventoryItemService;
use App\Models\Admin\QuoteItem;
use App\Models\Api\Accessory;
use App\Models\Api\Refurbish;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\select;

class RefurbishService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Refurbish::query();
    }

    /**
     * @return RefurbishService
     */
    public static function query(): RefurbishService
    {
        return new self();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function get($request): mixed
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
                    ->orWhere('cost', 'like', '%' . $request->input('query') . '%')
                    ->orWhereHas('quote_item', function ($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->input('query') . '%');
                    });
            });
        });
        return $build->latest()->paginate((int)$request->input('count', self::$COUNT));
    }


    /**
     * @param $data
     * @return mixed
     * @throws \Throwable
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$refurbish) {
            $refurbish = self::build()->create($data);
        });
        return $refurbish->refresh();
    }

    /**
     * @param $data
     * @param $refurbish
     * @return void
     * @throws \Throwable
     */
    public static function update($data, $refurbish): void
    {
        DB::transaction(function () use ($data, $refurbish){
            $refurbish->update($data);

            $quote_item  = QuoteItem::query()->find($data['quote_item_id']);
            if (!$quote_item) {
                throw new \Exception('Quote item not found');
            }

            $quote_item->update([
                'name' => $data['name'],
            ]);

            $quote = $quote_item->quote;


            $inventory_item = $quote_item->inventory_item;

            Helper::Log($quote->quotable, 'log', [
                "action" => "quote_item",
                "label" => $quote_item->name,
                "created_by" => Auth::user(),
                "description" => 'update '.$refurbish->uid.' '.$refurbish->status,
            ]);

            $inventory_item->update([
                'name' => $data['name'],
                'cost' => $data['inventory_cost'],
                'avg_cost' => $data['inventory_cost'],
            ]);

            $branch_inventory = $inventory_item->branch_inventory;
            $quantity = abs($quote_item->quantity);

            $branch_inventory->in_stock_quantity += $quantity;
            Helper::updatePhaseStatus($branch_inventory, QuoteService::query()->getInventoryStatus($branch_inventory));

            $pricingGroups = PricingGroupService::query()->get();

            foreach ($pricingGroups as $pricingGroup){
                $markup = $pricingGroup->amount;
                $cost = $inventory_item->avg_cost;
                $price = $cost * (1 + ($markup / 100));
                $margin = $price > 0 ? (($price - $cost) / $price) * 100 : 0;

                $inventory_item->branch_inventory->pricing_groups()->updateExistingPivot($pricingGroup->id, [
                    'price' => $price,
                    'inclusive_price' => $price,
                    'markup' => $markup,
                    'margin' => $margin,
                ]);
            }

            $refurbish->refresh();
        });

    }
}
