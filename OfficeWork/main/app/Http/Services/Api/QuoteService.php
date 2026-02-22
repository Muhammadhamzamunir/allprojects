<?php

namespace App\Http\Services\Api;

use App\Enums\InventoryStatusEnum;
use App\Enums\PurchaseOrderStatusEnum;
use App\Enums\SpecialOrderStatusEnum;
use App\Facades\Helper;
use App\Http\Services\Api\InventoryService;
use App\Http\Services\Database\InventoryItemService;
use App\Http\Services\Database\InventorySerialNumberService;
use App\Models\Admin\BranchInventory;
use App\Models\Admin\FaultItem;
use App\Models\Admin\InventoryItem;
use App\Models\Admin\PurchaseOrderItem;
use App\Models\Admin\Quote;
use App\Models\Admin\QuoteItem;
use App\Models\Admin\SpecialOrder;
use App\Models\Admin\WorkOrder;
use App\Models\Api\RefundItem;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class QuoteService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Quote::query();
    }

    /**
     * @return QuoteService
     */
    public static function query(): QuoteService
    {
        return new self();
    }

    /**
     * @param $request
     * @param $model
     * @return mixed
     */
    public function store($quote, $model = null): mixed
    {
        $newQuote = Quote::updateOrCreate(['id' => data_get($quote, 'id')], [
            'tax' => (float) $quote['tax'],
            'discount' => (float) $quote['discount'],
            'subtotal' => (float) $quote['subtotal'],
            'total' => (float) $quote['total'],
            'profit' => (float) $quote['profit'],
            'business_branch_id' => branch()->id
        ]);

        $needAttention = false;

        foreach (data_get($quote, 'items') as $item){
            $parent = $this->storeQuoteItem($quote, $item, $newQuote, $model);
            if(count($item['children']) > 0){
                foreach ($item['children'] as $child){
                    $child['parent_id'] = $parent->id;
                    $this->storeQuoteItem($quote, $child, $newQuote, $model);
                }
            }

        }

        $newQuote->update(['need_attention' => $needAttention]);

        return  $newQuote->refresh();
    }

    public function storeQuoteItem($request, $item, $newQuote, $model)
    {

        $needAttention = false;

        $removed_quantity = 0;
        if (isset($item['deleted'])) {
            $quoteItem = QuoteItem::find($item['id']);
            $removed_quantity = $this->handleRemovedItems($quoteItem, $item);
            if($item['deleted']){
                $this->deleteQuoteItemAndLog($quoteItem, $model);
                return;
            }
        }

        $inventoryItemId = $item['inventory_item']['id'] ?? null;
        $inventory_item = $inventoryItemId ? InventoryItemService::query()->find($inventoryItemId) : null;
        if (!$inventoryItemId && !empty($item['add_to_inventory'])) {
            $inventory_item = InventoryService::build()->createMiscellaneousInventory($item);
            $item['category'] = 'product';
        }else{
            if ($inventory_item && !$item['special_order'] && $model?->workOrder->type !== 'Estimate'){
                $pre_quote_item = $newQuote->nestedQuoteItems()->where('id', $item['id'])->first();
                if ($model?->workOrder->wasChanged(['type'])){
                    $quantity = ((int)$item['quantity'] + $removed_quantity) - ((int)$pre_quote_item?->reserved_quantity ?? 0) + ((int)$pre_quote_item?->special_order?->qty ?? 0);
                }else{
                    $quantity = ((int)$item['quantity'] + $removed_quantity) - ((int)$pre_quote_item?->quantity ?? 0) + ((int)$pre_quote_item?->special_order?->qty ?? 0);
                }
                if($quantity !== 0){
                    $branch_inventory = $inventory_item->branch_inventory;
                    $branch_inventory->in_stock_quantity -= $quantity;
                    if($model instanceof FaultItem){
                        $branch_inventory->in_order_quantity += $quantity;
                    }
                    Helper::updatePhaseStatus($branch_inventory, $this->getInventoryStatus($branch_inventory));
                }
            }
        }

        $needed_quantity =  0;
        $reserved_quantity =  0;
        if($model->workOrder->type !== 'Estimate'){
            $needed_quantity =  (int) $item['needed_quantity'];
            $reserved_quantity =  (int) $item['quantity'] - (int) $item['needed_quantity'];
        }

        $quote_item = QuoteItem::updateOrCreate(['id' => $item['id'], 'quote_id' => $newQuote->id],[
            'name' => $item['name'],
            'category' => $item['category'],
            'type' => $item['type'],
            'quantity' => (int) $item['quantity'],
            'needed_quantity' => $needed_quantity,
            'reserved_quantity' => $reserved_quantity,
            'price' => (float)$item['price'],
            'discount' => json_encode($item['discount_data']),
            'tax_class' => array_key_exists('tax_class', $item) ? json_encode($item['tax_class']) : null,
            'tax' => json_encode($item['tax_data']),
            'subtotal' => (float)$item['subtotal'],
            'cost' => (float)$item['cost'],
            'note' => $item['note'],
            'quote_id' => $newQuote->id,
            'parent_id' => $item['parent_id'],
            'pricing_group_id' => $item['pricing_group_id'],
            'inventory_item_id' => $inventory_item?->id,
            'user_id' => $item['employee']['id'] ?? $item['employee']?->id ?? null,
            'business_branch_id' => branch()->id,
            'warranty_expiry' => $item['warranty_expiry'] ?? null,
        ]);

        if((int) $item['needed_quantity'] > 0){
            $needAttention = true;
        }


        if($quote_item->wasRecentlyCreated && $model instanceof Workorder){
            Helper::Log($model,  'log',[
                "action" => "quote_item",
                "label" =>  $item['name'],
                "created_by" => Auth::user(),
                "description" => 'added '.$item['category']
            ]);
        }

        if(!is_null($item['refurbish'])){
            RefurbishService::build()->updateOrCreate(['id' => $item['refurbish']['id'], 'quote_item_id' => $quote_item->id],[
                'status' => $item['refurbish']['status'],
                'prev_cost' => (float)$item['cost'],
                'quote_item_id' => $quote_item->id,
                'business_branch_id' => $request->branch,
            ]);
        }

        if($item['category'] === 'product'){
            $branch_inventory = $inventory_item->branch_inventory;

            /* Special Order updateOrCreate */
            if($item['special_order']){
                $prevSpecialOrderQuantity = $quote_item->special_order?->qty ?? 0;
                $specialOrder = SpecialOrder::updateOrCreate(['id' => $quote_item->special_order?->id, 'quote_item_id' => $quote_item->id], [
                    'qty' => (int)$item['quantity'],
                    'quote_item_id' => $quote_item->id,
                    'inventory_item_id' => $inventory_item->id,
                    'business_branch_id' => $request->branch
                ]);

                if(!in_array($specialOrder->refresh()->status, [SpecialOrderStatusEnum::RECEIVED->value, SpecialOrderStatusEnum::FINISHED])){
                    $needAttention = true;
                }

                if($specialOrder->wasRecentlyCreated){
                    $pre_quote_item = $newQuote->nestedQuoteItems()->where('id', $item['id'])->first();
                    if($pre_quote_item){
                        $quantity = (int)$pre_quote_item?->quantity;
                        if($quantity !== 0){
                            $branch_inventory->in_stock_quantity += $quantity;
                            $branch_inventory->special_order_quantity += $quantity;
                            $branch_inventory->in_order_quantity -= $quantity;

                            if($inventory_item->inventory->serialized){
                                $pre_quote_item->serial_numbers->where('inventory_item_id', $inventory_item->id)->map(function($serial_number){
                                    $serial_number->quote_item_id = null;
                                    $serial_number->sell_at = null;
                                    $serial_number->save();
                                });
                            }
                        }
                    }else{
                        $quantity = (int)$quote_item['quantity'];
                        if($quantity !== 0){
                            $branch_inventory->special_order_quantity += $quantity;
                        }
                    }
                    $this->updatePurchaseOrderWithSpecialOrder($inventory_item, $specialOrder);
                }else{
                    $branch_inventory->special_order_quantity -= (int)($prevSpecialOrderQuantity - $specialOrder->qty);
                    if($specialOrder->purchase_order_item){
                        $purchaseOrderItem = $specialOrder->purchase_order_item;
                        $itemQuantity = $specialOrder->qty - $prevSpecialOrderQuantity;
                        $purchaseOrderItem->order_qty += (int)$itemQuantity;
                        $purchaseOrderItem->total_cost = $purchaseOrderItem->order_qty * $purchaseOrderItem->unit_cost;
                        $purchaseOrderItem->total = $purchaseOrderItem->total_cost;
                        $purchaseOrderItem->save();
                        $branch_inventory->purchase_order_quantity += (int)$itemQuantity;
                    }
                }

            }else{
                if(!is_null( $quote_item->special_order)){
                    $special_order = $quote_item->special_order;
                    $branch_inventory->special_order_quantity -= (int)$special_order->qty;
                    $special_order->delete();
                }
            }

            Helper::updatePhaseStatus($branch_inventory, $this->getInventoryStatus($branch_inventory));

            if($inventory_item->inventory?->serialized){
                /* Apply Serial Numbers with Item */
                $serial_numbers = $item['serial_numbers'];
                if (isset($serial_numbers[0]) && is_array($serial_numbers[0])) {
                    $serial_numbers = array_column($serial_numbers, 'id');
                }

                $previous_Serials = $quote_item->serial_numbers->pluck('id')->toArray();
                if(empty($previous_Serials)){
                    foreach ($serial_numbers as $serial_id){
                        $inventory_serial = InventorySerialNumberService::query()->find($serial_id);
                        $inventory_serial->update([
                            'quote_item_id' => $quote_item->id,
                            'sale_id' => $request->sale_id,
                            'sell_at' => Carbon::now(),
                        ]);
                    }
                }else{
                    $diff_for_remove =  array_diff($previous_Serials, $serial_numbers);
                    if(!empty($diff_for_remove)){
                        foreach ($diff_for_remove as $serial_id){
                            $inventory_serial = InventorySerialNumberService::query()->find($serial_id);
                            $inventory_serial->update([
                                'quote_item_id' => null,
                                'sale_id' => null,
                                'sell_at' => null,
                            ]);
                        }
                    }

                    $diff_for_create =  array_diff($serial_numbers, $previous_Serials);
                    if(!empty($diff_for_create)){
                        foreach ($diff_for_create as $serial_id){
                            $inventory_serial = InventorySerialNumberService::query()->find($serial_id);
                            $inventory_serial->update([
                                'quote_item_id' => $quote_item->id,
                                'sale_id' => $request->sale_id,
                                'sell_at' => Carbon::now(),
                            ]);
                        }
                    }
                }
            }
        }

        return $quote_item;
    }

    private function updatePurchaseOrderWithSpecialOrder(
        InventoryItem $inventoryItem,
        SpecialOrder $specialOrder
    ): void {
        $draftPurchaseOrderItem = $this->findDraftPurchaseOrderItem($inventoryItem);

        if ($draftPurchaseOrderItem) {
            $this->updateBranchInventoryQuantity($inventoryItem, $specialOrder->qty);
            $this->updatePurchaseOrderItemQuantities($draftPurchaseOrderItem, $specialOrder);
            $this->updateSpecialOrderDetails($specialOrder, $draftPurchaseOrderItem);
        }
    }

    private function updateBranchInventoryQuantity(
        InventoryItem $inventoryItem,
        int $quantity
    ): void {
        $branchInventory = $inventoryItem->branch_inventory;
        $branchInventory->purchase_order_quantity += $quantity;
        $branchInventory->save();
    }

    /**
     * @param InventoryItem $inventoryItem
     * @return ?PurchaseOrderItem
     */
    private function findDraftPurchaseOrderItem(InventoryItem $inventoryItem): ?PurchaseOrderItem
    {
        return PurchaseOrderItem::query()
            ->where('inventory_item_id', $inventoryItem->id)
            ->whereHas('purchase_order', function ($query) {
                $query->where('status', PurchaseOrderStatusEnum::DRAFT);
            })
            ->first();
    }

    /**
     * @param PurchaseOrderItem $purchaseOrderItem
     * @param SpecialOrder $specialOrder
     * @return void
     */
    private function updatePurchaseOrderItemQuantities(
        PurchaseOrderItem $purchaseOrderItem,
        SpecialOrder $specialOrder
    ): void {
        $purchaseOrderItem->order_qty += $specialOrder->qty;
        $purchaseOrderItem->total_cost = $purchaseOrderItem->order_qty * $purchaseOrderItem->unit_cost;
        $purchaseOrderItem->total = $purchaseOrderItem->total_cost;
        $purchaseOrderItem->save();
    }

    /**
     * @param SpecialOrder $specialOrder
     * @param PurchaseOrderItem $purchaseOrderItem
     * @return void
     */
    private function updateSpecialOrderDetails(
        SpecialOrder $specialOrder,
        PurchaseOrderItem $purchaseOrderItem
    ): void {
        $specialOrder->purchase_order_item_id = $purchaseOrderItem->id;
        $purchase_order = $purchaseOrderItem->purchase_order;
        $specialOrder->status = $purchase_order->status;
        $specialOrder->save();
    }



    public function refund($request, $model = null)
    {
        $quote = $request->quote;

        $newQuote = Quote::updateOrCreate(['id' => $request->input('quote.id')], [
            'tax' => (float) $quote['tax'],
            'discount' => (float) $quote['discount'],
            'subtotal' => (float) $quote['subtotal'],
            'total' => (float) $quote['total'],
            'business_branch_id' => $request->branch
        ]);

        $items = $quote['items'];

        $refund = RefundService::create([
            'tax' => (float) $quote['tax'],
            'discount' => (float) $quote['discount'],
            'subtotal' => (float) $quote['subtotal'],
            'total' => (float) $quote['total'],
            'created_by' => Auth::id()
        ]);

        $model->refunds()->save($refund);

        foreach ($items as $item){
            $pre_quote_item = $newQuote->nestedQuoteItems()->where('id', $item['id'])->first();
            $quantity = (int)$pre_quote_item?->quantity + (int)$item['quantity'];
            $inventory_item_id = empty($item['inventory_item']) ? null : $item['inventory_item']['id'];

            RefundItem::create([
                'quantity' => -1 * $item['quantity'],
                'reason' => $item['reason'] ?? null,
                'note' => $item['note'],
                'serials' => isset($item['serial_numbers']) ? json_encode($item['serial_numbers']) : null,  // Check if _originalSerialNumbers exists
                'quote_item_id' => $item['id'],
                'inventory_item_id' => $inventory_item_id,
                'refund_id' => $refund->id
            ]);

            $needed_quantity =  (int) $item['needed_quantity'];
            $reserved_quantity =  (int) $item['quantity'] - (int) $item['needed_quantity'];

            QuoteItem::updateOrCreate(['id' => $item['id'], 'quote_id' => $newQuote->id],[
                'name' => $item['name'],
                'category' => $item['category'],
                'quantity' => $quantity,
                'needed_quantity' => $needed_quantity,
                'reserved_quantity' => $reserved_quantity,
                'price' => (float)$item['price'],
                'discount' => json_encode($item['discount_data']),
                'tax' => json_encode($item['tax_data']),
                'subtotal' => (float)$item['subtotal'],
                'note' => $item['note'],
                'quote_id' => $newQuote->id,
                'pricing_group_id' => $item['pricing_group_id'],
                'inventory_item_id' => $inventory_item_id,
                'user_id' => $item['employee'] ?? null,
                'business_branch_id' => $request->branch
            ]);

        }
        return  $newQuote->refresh();
    }

    protected function handleRemovedItems($quoteItem, $item)
    {
        $delete_attribute = isset($item['delete_attribute']) ? $item['delete_attribute'] : null;
        if('miscellaneous' === $item['category']){
            return 0;
        }

        $inventoryItem = $quoteItem->inventory_item;
        $branchInventory = $inventoryItem->branch_inventory;

        if($delete_attribute) {
            if ('re-stock' === $delete_attribute['type']) {
                $branchInventory->in_stock_quantity += (int)$delete_attribute['quantity'];
                $branchInventory->in_order_quantity -= (int)$delete_attribute['quantity'];
                if ($inventoryItem->inventory->serialized) {
                    $this->clearSerialNumbers($quoteItem, $inventoryItem);
                }
            } else if ('rma' === $delete_attribute['type']) {
                $branchInventory->pending_returns_quantity += (int)$delete_attribute['quantity'];
                $branchInventory->in_order_quantity -= (int)$delete_attribute['quantity'];
                RMAService::create([
                    'qty' => (int)$delete_attribute['quantity'],
                    'reason' => $delete_attribute['reason'],
                    'inventory_item_id' => $inventoryItem->id,
                    'business_branch_id' => $branchInventory->business_branch->id
                ]);
            }
            Helper::updatePhaseStatus($branchInventory, $this->getInventoryStatus($branchInventory));

            $branchInventory->update();

            if($item['special_order']){
                $this->handleSpecialOrder($quoteItem, $branchInventory);
            }

            return (int)$delete_attribute['quantity'];
        }
    }

    /**
     * @param QuoteItem $quoteItem
     * @param BranchInventory $branchInventory
     * @return void
     */
    private function handleSpecialOrder(QuoteItem $quoteItem, BranchInventory $branchInventory): void
    {
        $purchaseOrderItem = $quoteItem->special_order->purchase_order_item;

        if ($purchaseOrderItem) {
            $this->updatePurchaseOrderItem($purchaseOrderItem, $quoteItem->quantity);
            $branchInventory->purchase_order_quantity -= (int) $quoteItem->quantity;
        }

        $branchInventory->special_order_quantity -= (int) $quoteItem->quantity;
        $quoteItem->special_order->delete();
    }

    /**
     * @param PurchaseOrderItem $purchaseOrderItem
     * @param int $quantity
     * @return void
     */
    private function updatePurchaseOrderItem(PurchaseOrderItem $purchaseOrderItem, int $quantity): void
    {
        $purchaseOrderItem->order_qty -= $quantity;
        $purchaseOrderItem->total_cost = $purchaseOrderItem->order_qty * $purchaseOrderItem->unit_cost;
        $purchaseOrderItem->total = $purchaseOrderItem->total_cost;
        $purchaseOrderItem->save();
    }

    /**
     * @param QuoteItem $quoteItem
     * @param InventoryItem $inventoryItem
     * @return void
     */
    private function clearSerialNumbers(QuoteItem $quoteItem, InventoryItem $inventoryItem): void
    {
        $quoteItem->serial_numbers
            ->where('inventory_item_id', $inventoryItem->id)
            ->map(function ($serialNumber) {
                $serialNumber->quote_item_id = null;
                $serialNumber->sell_at = null;
                $serialNumber->save();
            });
    }

    /**
     * @param QuoteItem $quoteItem
     * @param Model $model
     * @return void
     */
    private function deleteQuoteItemAndLog(QuoteItem $quoteItem, Model $model): void
    {
        $quoteItem->delete();

        if ($model instanceof WorkOrder) {
            Helper::Log($model, 'log', [
                "action" => "quote_item",
                "label" => $quoteItem['name'],
                "created_by" => Auth::user(),
                "description" => 'removed ' . $quoteItem['category']
            ]);
        }
    }

    /**
     * @param $branchInventory
     * @return string
     */
    public function getInventoryStatus($branchInventory): string
    {
        if ($branchInventory->in_stock_quantity <= 0) {
            return InventoryStatusEnum::OUT_OF_STOCK->value;
        } else if ($branchInventory->in_stock_quantity <= $branchInventory->point) {
            return InventoryStatusEnum::LOW_STOCK->value;
        } else {
            return InventoryStatusEnum::IN_STOCK->value;
        }
    }

    /**
     * @param $quote
     * @return void
     */
    public function markAsPurchased($quote): void
    {
        foreach ($quote->nestedQuoteItems as $item){
            $inventory_item = InventoryItemService::query()->find($item->inventory_item_id);
            if($item->category == 'product'){
                $branch_inventory = $inventory_item->branch_inventory;
                $branch_inventory->in_order_quantity -= abs((int)$item->quantity);
                Helper::updatePhaseStatus($branch_inventory, $this->getInventoryStatus($branch_inventory));
            }

            $inventory = $inventory_item?->inventory;
            $expiry = null;
            if($inventory){
                $expiry = $this->getWarrantyExpiry($inventory);
            }
            $item->warranty_expiry = $expiry;
            $item->paid = true;
            $item->update();
        }
    }

    public function markAsCancelled($quote): void
    {
        foreach ($quote->nestedQuoteItems as $item){
            $inventory_item = InventoryItemService::query()->find($item->inventory_item_id);
            if($item->category == 'product'){
                $branch_inventory = $inventory_item->branch_inventory;
                $branch_inventory->in_stock_quantity -= (int)$item->quantity;
                Helper::updatePhaseStatus($branch_inventory, $this->getInventoryStatus($branch_inventory));
            }
        }
    }

    private function getWarrantyExpiry($inventory): ?string
    {
        if (!$inventory->warranty) {
            return null;
        }

        $warranty = json_decode($inventory->warranty, true);

        $type = strtolower($warranty['type']);
        $value = $warranty['value'] ?? 0;

        $startDate = now();
        $expiryDate = clone $startDate;

        switch ($type) {
            case 'years':
                $expiryDate->addYears($value);
                break;
            case 'months':
                $expiryDate->addMonths($value);
                break;
            case 'days':
                $expiryDate->addDays($value);
                break;
            default:
                return null;
        }

        return $expiryDate->toDateString();
    }
}
