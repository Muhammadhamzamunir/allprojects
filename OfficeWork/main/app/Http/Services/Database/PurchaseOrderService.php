<?php

namespace App\Http\Services\Database;

use App\Enums\InventoryStatusEnum;
use App\Enums\SpecialOrderStatusEnum;
use App\Enums\TransferStatusEnum;
use App\Models\Admin\InventoryCosting;
use App\Models\Admin\PurchaseOrder;
use App\Models\Admin\PurchaseOrderItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    /**
     * @return PurchaseOrder
     */
    public static function query(): PurchaseOrder
    {
        return new PurchaseOrder();
    }

    /**
     * @return PurchaseOrderService
     */
    public static function build(): PurchaseOrderService
    {
        return new self();
    }

    public function get()
    {
        return $this->query()->latest()->get();
    }

    public function openPurchaseOrders($vendor_id)
    {
       return $this->query()->where([
           ['vendor_id', '=', $vendor_id],
           ['status', '=', 'draft']
       ])->first();
    }

    public function store($request)
    {
        DB::transaction(function () use ($request){
            $order_by_vendor = collect(json_decode($request->data))->groupBy('vendor');
            $branch = app('branch');
            foreach ($order_by_vendor as $vendor => $order) {
                if($vendor == "") continue;
                $purchaseOrder =  $this->openPurchaseOrders($vendor);
                if (is_null($purchaseOrder)){
                    $purchaseOrder = $this->query()->create([
                        'created_by' => Auth::id(),
                        'vendor_id' => $vendor,
                        'business_branch_id' => $branch->id
                    ]);
                }

                foreach ($order as $item) {
                    PurchaseOrderItem::query()->create([
                        'order_qty' => (int)$item->qty_to_order,
                        'inventory_item_id' => (int)$item->item_id,
                        'purchase_order_id' => $purchaseOrder->id,
                    ]);

                    $special_orders = SpecialOrderService::query()->currentBranch()
                        ->where('inventory_item_id', (int)$item->item_id)->whereNotIn('status', [SpecialOrderStatusEnum::RECEIVED->value, SpecialOrderStatusEnum::FINISHED->value])->get();
                    if(!$special_orders->isEmpty()){
                        $special_orders->toQuery()->update([
                            'purchase_order_id' => $purchaseOrder->id
                        ]);
                    }

                }
            }
        });

    }

    public function update($request, $purchaseOrder)
    {
        DB::transaction(function () use ($request, $purchaseOrder){
            $status = $request->status;
            $purchase_order_items = json_decode($request->purchase_order_items);
            $purchaseOrder->purchase_order_item()->delete();

            $received_qty = collect($purchase_order_items)->sum('received_qty');
            $extras = $received_qty > 0 ? ((float)$request->shipping + (float)$request->others)/$received_qty : 0;

            foreach ($purchase_order_items as $key => $item){
                $special_order_id = $item->special_order_id;
                $purchaseOrderItem = $purchaseOrder->purchase_order_item()->create([
                    'unit_cost' => (float)$item->cost,
                    'total_cost' => (float)$item->cost + (float)$extras,
                    'received_qty' => isset($item?->received_qty) ? (int)$item?->received_qty : 0,
                    'total' => (int)$item->total,
                    'order_qty' => (int)$item->order_qty,
                    'inventory_item_id' => $item->item_id,
                    'purchase_order_id' => $purchaseOrder->id,
                    'special_order_id' =>  !is_null($special_order_id) ? (int)$special_order_id : null,
                ]);

                $special_orders = SpecialOrderService::query()->currentBranch()
                    ->where('inventory_item_id', (int)$item->item_id)->whereNotIn('status', [SpecialOrderStatusEnum::RECEIVED->value, SpecialOrderStatusEnum::FINISHED->value])->get();

                if (SpecialOrderStatusEnum::RECEIVED->value == $status){
                    /* Calculate AVERAGE / FIFO Cost of Inventory*/
                    $inventoryItem = $purchaseOrderItem->inventory_item;
                    $average_cost = $this->inventoryAverageCost($inventoryItem);
                    $inventoryItem->avg_cost = $average_cost;
                    $inventoryItem->update();

                    /* Assign Serial Numbers of Inventory is Serialized */
                    if((bool)$inventoryItem->inventory->serialized){
                        InventorySerialNumberService::build()->createSerials($inventoryItem, (int)$item?->received_qty, 0, request()->branch);
                    }

                    /* Update Current Branch Inventory Stock */
                    $branchInventory = $inventoryItem->branch_inventory->where('business_branch_id', app('branch')->id)->first();
                    $in_stock_quantity = $branchInventory->in_stock_quantity + (int)$item->received_qty;
                    $branchInventory->in_stock_quantity = $in_stock_quantity;
                    $branchInventory->status = $in_stock_quantity > $branchInventory->point ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value;
                    $branchInventory->update();

                    /* Resolve Inventory NEED_TO_ORDER Items */
                    $need_to_orders = $inventoryItem->quote_item->where('needed_quantity', '>', 0);
                    if(!$need_to_orders->isEmpty()){
//                        $need_to_orders->each(function ($quote_item){
//                            $quote_item->needed_quantity = 0;
//                            $quote_item->update();
//                        });
                        $need_to_orders->toQuery()->update([
                            'needed_quantity' => 0
                        ]);
                    }

                        /* Mark Special Order as Received if PurchaseOrder has any Special Order */
                      if(!$special_orders->isEmpty()){
                        $special_orders->toQuery()->update([
                            'status' => SpecialOrderStatusEnum::RECEIVED->value
                        ]);
                      }

                    $purchaseOrder->update([
                        'receive_date' => Carbon::now(),
                    ]);
                }

                if(SpecialOrderStatusEnum::ORDERED->value == $status){
                    if(!$special_orders->isEmpty()){
                        $special_orders->toQuery()->update([
                            'status' => SpecialOrderStatusEnum::ORDERED->value
                        ]);
                    }
                }

            }

            $purchaseOrder->update([
                'status' => $status,
                'reference_number' => $request->reference,
                'due_date' => $request->expected_date,
                'ordered_date' => (SpecialOrderStatusEnum::ORDERED->value == $status) ? $request->order_date ?? carbon::now() : $request->order_date,
                'tracking_number' => $request->tracking_number,
                'shipping_via' => $request->shipping_via,
                'ship_to' => $request->ship_to,
                'subtotal' => $request->subtotal,
                'shipping' => $request->shipping,
                'others' => $request->others,
                'total' => $request->total,
                'vendor_note' => $request->vendor_note,
                'vendor_id' => $request->vendor_id,
            ]);
        });
    }


    public function inventoryAverageCost($inventory_item)
    {
        $purchase_order_items = $inventory_item->purchase_order_item;
        $inventory_cost = 0.0;
        foreach ($purchase_order_items as $purchase_order_item){
            $inventory_cost +=  $purchase_order_item->total_cost * $purchase_order_item->received_qty;
        }
        $received_qty = $purchase_order_items->sum('received_qty');
        $average_cost = $inventory_cost / ($received_qty > 0 ? $received_qty : 1);
        return round($average_cost, 2);
    }
}
