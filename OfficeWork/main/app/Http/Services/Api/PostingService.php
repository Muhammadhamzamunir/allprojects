<?php

namespace App\Http\Services\Api;

use App\Enums\InventoryStatusEnum;
use App\Http\Services\Database\InventorySerialNumberService;
use App\Models\Admin\InventoryItem;
use App\Models\Admin\InventorySerialNumber;
use App\Models\Admin\PurchaseOrderItem;
use App\Models\Api\Accessory;
use App\Models\Api\Posting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PostingService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Posting::query();
    }

    /**
     * @return PostingService
     */
    public static function query(): PostingService
    {
        return new self();
    }

    /**
     * @param $request
     * @return LengthAwarePaginator|Builder[]|Collection
     */
    public static function get($request): Collection|LengthAwarePaginator|array
    {
        $build = self::build()->currentBranch();
        if($request->has('count')){
            return $build->latest()->paginate((int) $request->input('count', self::$COUNT));
        }
        return $build->latest()->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function create($request): mixed
    {
        DB::transaction(function () use ($request, &$posting) {
            $posting = self::build()->create($request->except(['inventory_items']));

            $shipping = (int)$request->input('shipping');
            $other = (int)$request->input('other');
            $per_unit_extra = 0.0;

            $total_received_qty = collect($request->inventory_items)->sum('received_quantity');
            if($total_received_qty > 0){
                $per_unit_extra = ($shipping + $other) / $total_received_qty;
            }

            foreach ($request->inventory_items as $item) {
                $posting->postingInventoryItems()->create([
                    'inventory_item_id' => $item['inventory_item_id'],
                    'unit_cost' => $item['unit_cost'],
                    'received_quantity' => $item['received_quantity'],
                ]);

                $inventory_item = InventoryItem::query()->find($item['inventory_item_id']);
                $branch_inventory = $inventory_item->branch_inventory;

                /* Calculate AVERAGE / FIFO Cost of Inventory*/
                $old_inventory_cost = $branch_inventory->in_stock_quantity * $inventory_item->cost;
                $new_inventory_cost = $item['received_quantity'] * ($item['unit_cost'] + $per_unit_extra);

                $total_quantity = $item['received_quantity'] + $branch_inventory->in_stock_quantity;

                if ($total_quantity > 0) {
                    $average_per_unit_cost = ($old_inventory_cost + $new_inventory_cost) / $total_quantity;
                    $inventory_item->avg_cost = $average_per_unit_cost;
                    $inventory_item->save();
                }

                /* Assign Serial Numbers of Inventory is Serialized */
                if ((bool)$inventory_item->inventory->serialized && $item['received_quantity'] > 0) {
                    // Generate serial numbers using helper
                    $serialNumberData = [
                        'quantity' => $item['received_quantity'],
                        'type' => 'product',
                    ];
                    
                    $generatedSerialNumbers = generateSerialNumber($serialNumberData);
                    
                    // Ensure it's an array even if only one serial number is generated
                    if (!is_array($generatedSerialNumbers)) {
                        $generatedSerialNumbers = [$generatedSerialNumbers];
                    }

                    // Create serial number records
                    foreach ($generatedSerialNumbers as $index => $serialNumber) {
                        $serialData = [
                            'serial_number' => $serialNumber,
                            'warranty' => $inventory_item->inventory->warranty ?? null,
                            'inventory_item_id' => $inventory_item->id,
                            'business_branch_id' => $request->branch,
                            'purchase_order_item_id' => $item['purchase_order_item_id'] ?? null,
                        ];

                        // Assign quote_item_id if this serial is part of special orders
                        if (array_key_exists('special_orders', $item)) {
                            $current_quantity = 0;
                            
                            foreach ($item['special_orders'] as $special_order) {
                                $next_quantity = $current_quantity + $special_order['qty'];
                                if ($index >= $current_quantity && $index < $next_quantity) {
                                    $serialData['quote_item_id'] = $special_order['quote_item_id'];
                                    break;
                                }
                                $current_quantity = $next_quantity;
                            }
                        }

                        InventorySerialNumber::create($serialData);
                    }
                }

                $special_orders_qty = array_key_exists('special_orders', $item) ? collect($item['special_orders'])->sum('qty') : 0;
                /* Update Current Branch Inventory Stock */
                $branch_inventory->in_stock_quantity += ($item['received_quantity'] - $special_orders_qty);
                $branch_inventory->in_order_quantity += $special_orders_qty;
                $branch_inventory->special_order_quantity -= $special_orders_qty;
                $branch_inventory->purchase_order_quantity -= $item['received_quantity'];
                $branch_inventory->status = $branch_inventory->in_stock_quantity >= $branch_inventory->point ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value;
                $branch_inventory->save();

                /* Resolve Inventory NEED_TO_ORDER Items */
                $need_to_orders = $inventory_item->quote_item->where('needed_quantity', '>', 0);
                $availableForNeed = max(0, (int)$item['received_quantity'] - $special_orders_qty);

                if ($availableForNeed > 0 && !$need_to_orders->isEmpty()) {
                    $isSerialized = (bool) $inventory_item->inventory->serialized;
                    $availableSerials = collect();

                    if ($isSerialized) {
                        $availableSerials = InventorySerialNumber::query()
                            ->where('inventory_item_id', $inventory_item->id)
                            ->where('business_branch_id', $request->branch)
                            ->whereNull('quote_item_id')
                            ->orderBy('created_at')
                            ->get();
                    }

                    foreach ($need_to_orders->sortBy('created_at') as $quoteItem) {
                        if ($availableForNeed <= 0) {
                            break;
                        }

                        $needed = (int) $quoteItem->needed_quantity;
                        if ($needed <= 0) {
                            continue;
                        }

                        $assignable = min($needed, $availableForNeed);
                        if ($assignable <= 0) {
                            continue;
                        }

                        $assignedCount = $assignable;

                        if ($isSerialized) {
                            $serialsToAssign = $availableSerials->splice(0, $assignable);

                            $assignedCount = $serialsToAssign->count();
                            if ($assignedCount <= 0) {
                                continue;
                            }

                            foreach ($serialsToAssign as $serialNumber) {
                                $serialNumber->update([
                                    'quote_item_id' => $quoteItem->id,
                                ]);
                            }
                        }

                        $newNeeded = max(0, $needed - $assignedCount);
                        $newReserved = max(0, (int)$quoteItem->quantity - $newNeeded);

                        $quoteItem->update([
                            'needed_quantity' => $newNeeded,
                            'reserved_quantity' => $newReserved,
                        ]);

                        $availableForNeed -= $assignedCount;
                    }
                }
            }

            if(!is_null($request->input('grn_id'))){
                $grn = GRNService::build()->find($request->input('grn_id'));
                $grn->status = 'posted';
                $grn->save();
            }

        });

        return $posting->refresh();
    }
}
