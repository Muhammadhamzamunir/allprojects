<?php

namespace App\Http\Services\Api;

use App\Facades\Helper;
use App\Http\Services\Database\InventoryItemService;
use App\Http\Services\Database\SpecialOrderService;
use App\Models\Admin\PurchaseOrder;
use App\Models\Admin\PurchaseOrderItem;
use App\Models\Admin\SpecialOrder;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return PurchaseOrder::query();
    }


    /**
     * @param $request
     * @return LengthAwarePaginator
     */
    public static function get($request): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        $build = self::query()->currentBranch();
        $build->when($request->filled('query'), function($query) use ($request) {
            $searchTerm = $request->input('query');
            $query->where(function($q) use ($searchTerm) {
                $q->where('uid', 'like', '%'.$searchTerm.'%');
            });
        })->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        })->when($request->filled('filters'), function($query) use ($request) {
            $filters = json_decode($request->get('filters'), true);
            foreach ($filters as $filter) {
                if(!empty($filter['selected'])){
                    $query->whereIn($filter['id'], $filter['selected']);
                }
            }
        })->with([
            'vendor.client.business',
            'purchase_order_item.inventory_item.inventory'
        ]);
        return $build->latest()->paginate((int) $request->input('count', self::$COUNT));
    }

    /**
     * @param $vendor_id
     * @return Model|null
     */
    public static function openPurchaseOrders($vendor_id): Model|null
    {
        return self::query()->where([
            ['vendor_id', '=', $vendor_id],
            ['status', '=', 'Draft']
        ])->first();
    }

    /**
     * @param $request
     * @return void
     */
    public static function createGroupOrder($request): void
    {
        DB::transaction(function () use ($request) {
            $order_by_vendor = collect($request->except(['branch']))->filter(function ($item) {
                return !is_null($item['vendor_id']);
            })->groupBy('vendor_id');
            foreach ($order_by_vendor as $vendor => $order) {
                if($vendor == "") continue;
                $purchaseOrder =  self::openPurchaseOrders($vendor);
                if (is_null($purchaseOrder)){
                    $purchaseOrder = self::query()->create([
                        'created_by' => Auth::id(),
                        'status' => 'Draft',
                        'vendor_id' => $vendor,
                        'business_branch_id' => $request->branch
                    ]);
                }

                foreach ($order as $item) {
                    $purchaseOrderItem = PurchaseOrderItem::query()->create([
                        'order_qty' => (int)$item['order_qty'],
                        'inventory_item_id' => $item['inventory_item_id'],
                        'purchase_order_id' => $purchaseOrder->id,
                    ]);

                    if(!empty($item['special_orders'])){
                        foreach ($item['special_orders'] as $special_order) {
                            $specialOrder = SpecialOrder::find($special_order);
                            $specialOrder->status = $purchaseOrder->status;
                            $specialOrder->purchase_order_item_id = $purchaseOrderItem?->id;
                            $specialOrder->save();
                        }
                    }

                     $inventory_item = InventoryItemService::query()->find($item['inventory_item_id']);
                    $branch_inventory = $inventory_item->branch_inventory;
                    $branch_inventory->purchase_order_quantity += (int)$item['order_qty'];
                    $branch_inventory->save();
                }

            }
        });
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$purchaseOrder) {

            $purchaseOrder = PurchaseOrder::create([
                'vendor_id' => $request->vendor_id,
                'reference_number' => $request->reference_number,
                'ordered_date' => $request->ordered_date,
                'tracking_number' => $request->tracking_number,
                'due_date' => $request->due_date,
                'shipping_via' => $request->shipping_via,
                'shipping' => $request->shipping,
                'others' => $request->others,
                'subtotal' => $request->subtotal,
                'ship_to' => $request->ship_to,
                'total' => $request->total,
                'vendor_note' => $request->vendor_note,
                'created_by' => $request->created_by['id'],
                'status' => $request->status['name'],
                'business_branch_id' => $request->branch,
            ]);


            $purchaseOrderItemsData = [];
            foreach ($request->items as $item) {
                $purchaseOrderItemsData[] = [
                    'purchase_order_id' => $purchaseOrder->id,
                    'inventory_item_id' => $item['inventory_item'][0]['id'],
                    'order_qty' => $item['ordered_qty'],
                    'received_qty' => 0,
                    'unit_cost' => $item['unit_cost'],
                    'total_cost' => $item['unit_cost'] * $item['ordered_qty'],
                    'total' => $item['unit_cost'] * $item['ordered_qty'],
                ];
            }


            PurchaseOrderItem::insert($purchaseOrderItemsData);
        });


        return $purchaseOrder->load('purchase_order_item.inventory_item.inventory');
    }

    /**
     * @param $request
     * @param $purchase_order
     * @return mixed
     */
    public static function update($request, $purchase_order): mixed
    {
        DB::transaction(function () use ($request, $purchase_order) {
            $originalStatus = $purchase_order->status;

            $purchase_order->update([
                'vendor_id' => $request->vendor_id,
                'reference_number' => $request->reference_number,
                'ordered_date' => $request->ordered_date,
                'tracking_number' => $request->tracking_number,
                'due_date' => $request->due_date,
                'shipping_via' => $request->shipping_via,
                'shipping' => $request->shipping,
                'others' => $request->others,
                'subtotal' => $request->subtotal,
                'ship_to' => $request->ship_to,
                'total' => $request->total,
                'vendor_note' => $request->vendor_note,
                'created_by' => $request->created_by['id'],
                'status' => $request->status['name'],
                'business_branch_id' => $request->branch,
            ]);

            if ($originalStatus !== $purchase_order->status) {
                if ('Ordered' === $purchase_order->status) {
                    $purchase_order->ordered_date = Carbon::now()->toDateTimeString();
                    $purchase_order->save();
                }
            }

            $purchaseOrderItemsData = [];
            $existingItemIds = [];

            foreach ($request->items as $item) {

                $existingItem = PurchaseOrderItem::where('id', $item['purchase_order_item_id'] ?? null)->first();
                if ($existingItem) {
                    $existingItem->update([
                        'order_qty' => $item['ordered_qty'],
                        'received_qty' => $item['received_qty'],
                        'unit_cost' => $item['unit_cost'],
                        'total_cost' => $item['unit_cost'] * $item['ordered_qty'],
                        'total' => $item['unit_cost'] * $item['ordered_qty'],
                    ]);
                    $existingItemIds[] = $existingItem->id;
                } else {

                    $purchaseOrderItemsData[] = [
                        'purchase_order_id' => $purchase_order->id,
                        'inventory_item_id' => $item['inventory_item'][0]['id'],
                        'order_qty' => $item['ordered_qty'],
                        'received_qty' => $item['received_qty'],
                        'unit_cost' => $item['unit_cost'],
                        'total_cost' => $item['unit_cost'] * $item['ordered_qty'],
                        'total' => $item['unit_cost'] * $item['ordered_qty'],
                    ];
                }

                if ($originalStatus !== $purchase_order->status) {
                    foreach ($existingItem->special_orders as $special_order){
                        $special_order->status = self::getSpecialOrderStatuses($purchase_order->status);
                        $special_order->save();
                    }
                }
            }

            $purchase_order->purchase_order_item()->whereNotIn('id', $existingItemIds)->delete();

            if (!empty($purchaseOrderItemsData)) {
                PurchaseOrderItem::insert($purchaseOrderItemsData);
            }
        });


        return $purchase_order->load('purchase_order_item.inventory_item.inventory');
    }

    /**
     * @param $status
     * @return string
     */
    protected static function getSpecialOrderStatuses($status): string
    {
        return match ($status) {
            'Draft' => 'not ordered',
            'Ordered' => 'ordered',
            'Partially Received' => 'ordered',
            'Received' => 'received',
            'Pending' => 'pending',
            'In RMA' => 'pending',
            'Cancelled' => 'cancelled',
            'Closed' => 'closed',
        };
    }



}
