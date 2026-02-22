<?php

namespace App\Http\Services\Database;

use App\Enums\InventoryStatusEnum;
use App\Http\Services\Database\InventoryService;
use App\Models\Admin\InventoryTransfer;
use App\Models\Admin\InventoryTransferItems;
use Dflydev\DotAccessData\Data;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryTransferService
{

    /**
     * @return InventoryTransfer
     */
    public static function query(): InventoryTransfer
    {
        return new InventoryTransfer();
    }

    /**
     * @return InventoryTransferService
     */
    public static function build(): InventoryTransferService
    {
        return new self();
    }


    /**
     * @return Collection
     */
    public function get(): \Illuminate\Database\Eloquent\Collection
    {
        $branch = app('branch');
        $transfers = $this->query()->where('sending_shop', $branch->id)->orWhere(function ($query) use ($branch){
            $query->where('receiving_shop', $branch->id)->whereIn('status', ['in transit', 'received']);
        })->orderBy('updated_at', 'desc')->get();
        return $transfers;
    }

    /**
     * @param $inventory_item
     * @return Builder[]|Collection
     */
    public function getTransfersItemsByInventoryItem($inventory_item): Collection|array
    {
       return InventoryTransferItems::query()->whereHas('inventory_transfer', function ($transfer) use($inventory_item) {
            $branch = app('branch');
            if($branch->main){
                $query = $transfer->where('status', 'requested')->where('sending_shop', $branch->id);
            }else{
                $query = $transfer->where('business_branch_id', app('branch')->id);
            }
            return $query;
        })->where('inventory_item_id', $inventory_item->id)->get();

    }

    /**
     * @param $request
     * @return mixed
     */
    public function store($request): mixed
    {
        DB::transaction(function() use ($request, &$transfer) {
            $status = $request->status;
            $current_branch = app('branch');
            $transfer = InventoryTransfer::create([
                'status' => $status,
                'reference_number' => $request->reference,
                'due_date' => $request->deliver_by_date,
                'ordered_date' => $request->order_date,
                'tracking_number' => $request->tracking_number,
                'shipping_via' => $request->shipping_via,
                'notes' => $request->notes,
                'sending_shop' => $request->from,
                'receiving_shop' => $request->to,
                'created_by' => Auth::id(),
                'business_branch_id' => $current_branch->id
            ]);

            $items = json_decode($request->transfer_items);
            foreach ($items as $item) {
                $inventory_transfer_item = InventoryTransferItems::query()->create([
                    'send_qty' => (int)$item->send_qty,
                    'inventory_item_id' => (int)$item->item_id,
                    'inventory_transfer_id' => $transfer->id,
                ]);
                $branchInventory = $inventory_transfer_item->inventory_item->branch_inventory->where('business_branch_id', $request->from)->first();

                if ($status === "in transit"){
                    $in_stock_quantity = $branchInventory->in_stock_quantity - (int)$item->send_qty;
                    $branchInventory->in_stock_quantity = $in_stock_quantity;
                    $branchInventory->status = $in_stock_quantity == 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : ($in_stock_quantity > $branchInventory->point ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value);
                    $branchInventory->update();

                    $inventory_transfer_item->transit_qty = (int)$item->send_qty;
                    $inventory_transfer_item->send_qty = 0;
                    $inventory_transfer_item->update();
                }
            }


        });
        return $transfer;
    }

    public function update($request, $transfer)
    {
        DB::transaction(function() use ($request, $transfer) {

            $status = $request->status;
            $items = json_decode($request->transfer_items);
            $transfer->inventory_transfer_item()->delete();

            foreach ($items as $item) {
                $inventory_transfer_item = $transfer->inventory_transfer_item()->create([
                    'received_qty' => isset($item?->received_qty) ? (int)$item?->received_qty : 0,
                    'send_qty' =>  isset($item?->send_qty) ? (int)$item->send_qty : 0,
                    'transit_qty' => isset($item?->transit_qty) ? (int)$item?->transit_qty : 0,
                    'inventory_item_id' => $item->item_id,
                ]);
                $branchInventory = $inventory_transfer_item->inventory_item->branch_inventory->where('business_branch_id', $request->to)->first();

                if ($status === "in transit"){
                    $in_stock_quantity = $branchInventory->in_stock_quantity - (int)$item->send_qty;
                    $branchInventory->in_stock_quantity = $in_stock_quantity;
                    $branchInventory->status = $in_stock_quantity == 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : ($in_stock_quantity > $branchInventory->point ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value);
                    $branchInventory->update();

                    $inventory_transfer_item->transit_qty = (int)$item->send_qty;
                    $inventory_transfer_item->send_qty = 0;
                    $inventory_transfer_item->update();
                }

                if ($status === "received"){
                    $in_stock_quantity = $branchInventory->in_stock_quantity + (int)$item->transit_qty;
                    $branchInventory->in_stock_quantity = $in_stock_quantity;
                    $branchInventory->status = $in_stock_quantity == 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : ($in_stock_quantity > $branchInventory->point ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value);
                    $branchInventory->update();

                    $inventory_transfer_item->transit_qty = 0;
                    $inventory_transfer_item->received_qty = (int)$item->transit_qty;
                    $inventory_transfer_item->update();
                }
            }

            $transfer->update([
                'status' => is_null($status) ? $transfer->status : $status,
                'reference_number' => $request->reference,
                'due_date' => $request->deliver_by_date,
                'ordered_date' => $request->order_date,
                'tracking_number' => $request->tracking_number,
                'shipping_via' => $request->shipping_via,
                'notes' => $request->notes,
                'sending_shop' => $request->from,
                'receiving_shop' => $request->to,
            ]);


        });
    }
    /**
     * @param $transfer
     * @return void
     */
    public function approveTransfer($transfer): void
    {
        DB::Transaction(function () use ($transfer){
            $items = json_decode($transfer->inventory);
            foreach ($items as $key =>$item){
                $inventory_item = InventoryItemService::query()->find($item->item_id);
                $from = $inventory_item->branch_inventory->where('business_branch_id', $transfer->from)->first();
                if ($from){
                    $adjustedQty = $from?->in_stock_quantity - (int)$items[$key]->qty;
                    $from->in_stock_quantity = $adjustedQty;
                    $from->status = $adjustedQty == 0 ? 'Out of Stock' : ( $adjustedQty > $from->min_quantity ? 'In Stock' : 'Need to Order');
                    $from->update();
                }
            }
            $transfer->status = 'in transit';
            $transfer->update();
        });
    }

    /**
     * @param $transfer
     * @return void
     */
    public function markReceived($transfer): void
    {
        DB::Transaction(function () use ($transfer){
            $items = json_decode($transfer->inventory);
            foreach ($items as $key =>$item){
                $inventory_item = InventoryItemService::query()->find($item->item_id);
                $branch_inventory = $inventory_item->branch_inventory;
                $to = $branch_inventory->where('business_branch_id', $transfer->to)->first();
                $from = $branch_inventory->where('business_branch_id', $transfer->from)->first();
                if (!is_null($to)){
                    $to->in_transfer = false;
                    $adjustedQty = (int)$to?->in_stock_quantity + ((int)$transfer->transfer_qty - (int)$to->in_order_quantity);
                    $to->in_stock_quantity = $adjustedQty;
                    $to->status = $adjustedQty == 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : ( $adjustedQty > $to->min_quantity ?  InventoryStatusEnum::IN_STOCK->value :  InventoryStatusEnum::LOW_STOCK->value);
                    $to->update();
                }

                /* Update => Make WorkOrder waiting for these parts Ready*/
                $inventory_item->quote_item->map(function ($item){
                    $ticket =  $item->quote->ticket->first();
                    $workOrder =  $ticket->work_order->first();

                    if(!is_null($workOrder) && 'waiting for parts' == $workOrder->status){
                        $workOrder->status = 'ready';
                        $workOrder->update();
                    }
                });
            }
            $transfer->status = 'received';
            $transfer->update();
        });
    }

    /**
     * @param $transfer
     * @return void
     */
    public function cancelTransfer($transfer): void
    {
        DB::Transaction(function () use ($transfer){
            $items = json_decode($transfer->inventory);
            foreach ($items as $key =>$item){
                $inventory_item = InventoryItemService::query()->find($item->item_id);
                $to = $inventory_item->branch_inventory->where('business_branch_id', $transfer->to)->first();
                if ($to){
                    $to->in_transfer = 0;
                    $to->update();
                }
            }
            $transfer->status = 'rejected';
            $transfer->update();
        });
    }
}
