<?php

namespace App\Http\Services\Database;

use App\Enums\InventoryStatusEnum;
use App\Enums\SpecialOrderStatusEnum;
use App\Facades\Helper;
use App\Models\Admin\MiscellaneousItem;
use App\Models\Admin\Quote;
use App\Models\Admin\QuoteItem;
use App\Models\Admin\SpecialOrder;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use ZipStream\Test\DataDescriptorTest;

class QuoteService
{
    /**
     * @return Quote
     */
    public static function query(): Quote
    {
        return new Quote();
    }

    /**
     * @return QuoteService
     */
    public static function build(): QuoteService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public function getAllQuotes(): mixed
    {
        return $this->query()->where('business_branch_id', app('branch')->id)->orderBy('updated_at', 'desc')->get();
    }

    /**
     * @param $adjustInventory
     * @param $prev_quote
     * @param $quote
     * @param $special_orders
     * @return mixed
     */
    public function createQuote($adjustInventory, $prev_quote, $quote, $special_orders): mixed
    {

        DB::transaction(function () use (&$newQuote, $prev_quote, $quote, $special_orders, $adjustInventory) {
            $items = collect($quote->items);
//            dd($items);
            $newQuote = Quote::updateOrCreate(['id' => $prev_quote?->id], [
                'total_tax' => (float)$items->sum('tax_amount'),
                'global_tax' => json_encode($quote->global_tax),
                'global_tax_amount' => (float)$quote->global_tax_amount,
                'total_discount' => (float)$items->sum('discount_amount'),
                'global_discount_amount' => (float)$quote->global_discount_amount,
                'global_discount' => json_encode($quote->global_discount),
                'subtotal' => (float)$quote->subtotal,
                'total' => (float)$quote->total,
                'business_branch_id' => app('branch')->id
            ]);

            $this->handleQuoteItems($quote, $newQuote, $prev_quote, $special_orders, $adjustInventory);
        });

        return $newQuote->refresh();
    }

    /**
     * @param $quote
     * @param $newQuote
     * @param $prev_quote
     * @param $special_orders
     * @param $adjustInventory
     * @return void
     * @throws \Exception
     */
    protected function handleQuoteItems($quote, $newQuote, $prev_quote, $special_orders, $adjustInventory): void
    {
        foreach ($quote->items as $key => $item) {
            $prev_quote_item = $prev_quote?->quoteItems->where('name', $item->item)->first();
            $inventory_item = $this->handleInventoryAdjustments($item, $adjustInventory, $prev_quote);
            $quote_item = QuoteItem::create([
                'name' => $item->item,
                'category' => $item->category,
                'quantity' => (int)$item->qty,
                'needed_quantity' => $item->special_order ? 0 : (int)$item->needed_qty,
                'reserved_quantity' => $item->special_order ? 0 : (int)$item->reserved_qty,
                'price' => (float)$item->price,
                'discount_name' => json_decode($item->discount_name)?->name,
                'discount' => $item->discount,
                'discount_amount' => (float)$item->discount_amount,
                'tax_class' => json_decode($item->tax_class)?->id,
                'tax' => $item->tax,
                'tax_amount' => (float)$item->tax_amount,
                'subtotal' => (float)$item->subtotal,
                'paid' => $prev_quote_item?->paid ?? false,
                'note' => $item->note,
                'quote_id' => $newQuote->id,
                'inventory_item_id' => $inventory_item?->id,
                'business_branch_id' => app('branch')->id
            ]);
            $this->handleSpecialOrders($item, $quote_item, $special_orders, $prev_quote_item);
            $this->handleMiscellaneousItems($item, $quote_item, $prev_quote);
//            $this->handleSerializedItems($item, $quote_item, $inventory_item);
        }
    }

    /**
     * @param $item
     * @param $quote_item
     * @param $inventory_item
     * @return void
     */
    protected function handleSerializedItems($item, $quote_item, $inventory_item): void
    {
        $inventory = $inventory_item->inventory;
        if($inventory->serialized){
            $serial_numbers = $item->serial_numbers;
            if(!is_null($serial_numbers)){
                foreach (range(0, $quote_item->quantity - 1) as $index) {
                    $inventory_serial = InventorySerialNumberService::build()->find($serial_numbers[$index]);
                    $inventory_serial->update([
                        'quote_item_id' => $quote_item->id,
                        'sell_at' => Carbon::now(),
                    ]);
                }
            }else{
                $inventory_item_serials = $inventory_item->serial_numbers;
                if(!$inventory_item_serials->isEmpty()){
                    foreach (range(0, $quote_item->quantity - 1) as $index) {
                        $inventory_serial = $inventory_item_serials[$index];
                        $inventory_serial->update([
                            'quote_item_id' => $quote_item->id,
                            'sell_at' => Carbon::now(),
                        ]);
                    }
                }
            }
        }
    }
    /**
     * @param $item
     * @param $adjustInventory
     * @param $prev_quote
     * @return null
     * @throws \Exception
     */
    protected function handleInventoryAdjustments($item, $adjustInventory, $prev_quote)
    {
        $inventory_item = null;
        if ($item->item_id != "undefined" && $item->item_id != "") {
            $inventory_item = InventoryItemService::query()->find($item->item_id);
            if ($inventory_item && $adjustInventory) {
                $this->adjustInventoryQuantity($inventory_item, $item);
            }
        }

        return $inventory_item;
    }

    /**
     * @param $item
     * @param $quote_item
     * @param $special_orders
     * @return void
     */
    protected function handleSpecialOrders($item, $quote_item, $special_orders, $prev_quote_item): void
    {
        if ($item->special_order) {
            $special_order = SpecialOrderService::query()->where('inventory_item_id', $item->item_id)->whereIn('id', $special_orders)->first();
            if ($special_order) {
                $special_order->update(['qty' => (int)$item->qty, 'quote_item_id' => $quote_item->id]);
            } else {
                SpecialOrder::create([
                    'qty' => (int)$item->qty,
                    'quote_item_id' => $quote_item->id,
                    'inventory_item_id' => $item->item_id,
                    'business_branch_id' => app('branch')->id
                ]);
            }
        }else{
            if(!is_null($prev_quote_item?->special_order)){
                $prev_quote_item->special_order->delete();
            }
        }
    }

    /**
     * @param $item
     * @param $quote_item
     * @param $prev_quote
     * @return void
     */
    protected function handleMiscellaneousItems($item, $quote_item, $prev_quote): void
    {
        if ($item->status === 'Misc') {
            $miscellaneous_item = $prev_quote?->quoteItems->where('name', $item->item)->first()?->miscellaneous_item;
            MiscellaneousItem::updateOrCreate(['id' => $miscellaneous_item?->id], [
                'name' => $item->item,
                'qty' => (int)$item->qty,
                'cost' => (float)$item->item_cost,
                'price' => (float)$item->price,
                'quote_item_id' => $quote_item->id,
                'inventory_item_id' => null,
                'business_branch_id' => app('branch')->id
            ]);
        }
    }
    public function update($prevQuote, $request){

        $quote = json_decode($request->quote);
        DB::transaction(function() use ($prevQuote, $quote, $request)  {
            $prevQuote->update([
                'total_tax' => (float) $quote->total_tax,
                'global_tax' => json_encode($quote->global_tax),
                'global_tax_amount' => (float) $quote->global_tax_amount,
                'total_discount' => (float) $quote->total_discount,
                'global_discount_amount' => (float) $quote->global_discount_amount,
                'global_discount' => json_encode($quote->global_discount),
                'subtotal' => (float) $quote->subtotal,
                'total' => (float) $quote->total,
                'business_branch_id' => app('branch')->id
            ]);
            foreach($quote->items as  $item){
                if(isset($item->quote_item_id)){
                    $quote_item = QuoteItem::find($item->quote_item_id);
                }else{
                    $quote_item = QuoteItem::create([
                        'name' => $item->item,
                        'category' => $item->category,
                        'quantity' => (int) $item->qty,
                        'price' => (float)trim($item->price, '$'),
                        'discount_name' =>  json_decode($item->discount_name)?->name,
                        'discount' => $item->discount,
                        'discount_amount' => (float) $item->discount_amount,
                        'tax_class' => json_decode($item->tax_class)?->id,
                        'tax' => $item->tax,
                        'tax_amount' => (float) $item->tax_amount,
                        'subtotal' => (float) trim($item->subtotal, '$'),
                        'paid' => true,
                        'note' => $item->note,
                        'quote_id' => $prevQuote->id,
                        'inventory_item_id' => $item->item_id,
                        'business_branch_id' => app('branch')->id
                    ]);

                    $inventory_item = $quote_item->inventory_item;
                    $this->adjustInventoryQuantity($inventory_item, $item);
                    $inventory = $inventory_item->inventory;

                    if($inventory->serialized){
                        $serial_numbers = $item->serial_numbers;
                        if(!is_null($serial_numbers)){
                            foreach (range(0, $quote_item->quantity - 1) as $index) {
                                $inventory_serial = InventorySerialNumberService::build()->find($serial_numbers[$index]);
                                $inventory_serial->update([
                                    'quote_item_id' => $quote_item->id,
                                    'sale_id' => $request->sale_id,
                                    'sell_at' => Carbon::now(),
                                ]);
                                $inventory_serial->delete();
                            }
                        }else{
                            $inventory_item_serials = $inventory_item->serial_numbers;
                            if(!$inventory_item_serials->isEmpty()){
                                foreach (range(0, $quote_item->quantity - 1) as $index) {
                                    $inventory_serial = $inventory_item_serials[$index];
                                    $inventory_serial->update([
                                        'quote_item_id' => $quote_item->id,
                                        'sale_id' => $request->sale_id,
                                        'sell_at' => Carbon::now(),
                                    ]);
                                    $inventory_serial->delete();
                                }
                            }
                        }
                    }
                }
//                dd($item->extra);
                if(!empty($item->extra)){
                    foreach ($item->extra as $action){
                        $action->sale_id = $request->sale_id;
                        $action->quote_item_id = $quote_item->id;
                        AfterSalesActionService::build()->create($action);
                    }
                }
            }
        });
    }

    /**
     * @param $request
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function storeQuote($request): mixed
    {
        $quote = json_decode($request->quote);
        DB::transaction(function() use (&$newQuote, $quote)  {
            $items = collect($quote->items);
            $newQuote = Quote::create([
                'total_tax' => (float) $items->sum('tax_amount'),
                'global_tax' => json_encode($quote->global_tax),
                'global_tax_amount' => (float) $quote->global_tax_amount,
                'total_discount' => (float) $items->sum('discount_amount'),
                'global_discount_amount' => (float) $quote->global_discount_amount,
                'global_discount' => json_encode($quote->global_discount),
                'subtotal' => (float) $quote->subtotal,
                'total' => (float) $quote->total,
                'business_branch_id' => app('branch')->id
            ]);
        });

        foreach ($quote->items as $item){
            $inventory = InventoryService::build()->findInventory($item->item);
            $inventoryId = $item->item_id;
            if ($inventoryId == "undefined" || $inventoryId == "") {
                $inventoryId = null;
            }
            if (isset($inventory)){
                $inventory_item = InventoryItemService::query()->find($item->item_id);
                $branch_inventory = $inventory_item->branch_inventory->where('business_branch_id', app('branch')->id)->first();
                $branch_inventory->in_stock_quantity = (int)$branch_inventory->in_stock_quantity > 0 ? (int)$branch_inventory->in_stock_quantity - ((int) $item->qty) : 0;
                $branch_inventory->status = strtolower($item->status) != InventoryStatusEnum::SPECIAL_ORDER->value ? $branch_inventory->in_stock_quantity <= 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : ( $branch_inventory->in_stock_quantity > $branch_inventory->point ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value): InventoryStatusEnum::SPECIAL_ORDER->value;
                $branch_inventory->update();
            }

            $quote_item = QuoteItem::updateOrCreate(['quote_id' => $newQuote->id, 'inventory_item_id' => $inventoryId],[
                'name' => $item->item,
                'category' => $item->category,
                'quantity' => (int) $item->qty,
                'price' => (float)$item->price,
                'discount_name' => json_decode($item->discount_name)?->name,
                'discount' => $item->discount,
                'discount_amount' => (float) $item->discount_amount,
                'tax_class' => json_decode($item->tax_class)?->id,
                'tax' => $item->tax,
                'tax_amount' => (float) $item->tax_amount,
                'subtotal' => (float) trim($item->subtotal, '$'),
                'paid' => $item->paid,
                'note' => $item->note,
                'quote_id' => $newQuote->id,
                'inventory_item_id' => $inventoryId,
                'business_branch_id' => app('branch')->id
            ]);


            $inventory_item = $quote_item->inventory_item;

            if($item->status == 'Misc'){
                MiscellaneousItem::create([
                    'name' => $item->item,
                    'qty' => (int) $item->qty,
                    'cost' =>  (float) $item->item_cost,
                    'price' =>  (float) $item->price,
                    'quote_item_id' => $quote_item->id,
                    'inventory_item_id' => $inventory_item?->id,
                    'business_branch_id' => app('branch')->id
                ]);
                return $newQuote->refresh();
            }

            if($item->special_order){
                SpecialOrder::create([
                    'qty' => (int) $item->qty,
                    'quote_item_id' => $quote_item->id,
                    'inventory_item_id' => $inventory_item->id,
                    'business_branch_id' => app('branch')->id
                ]);
            }
            $inventory = $inventory_item?->inventory;
            if($inventory?->serialized){
                $serial_numbers = $item->serial_numbers;
                if(!is_null($serial_numbers)){
                    foreach (range(0, $quote_item->quantity - 1) as $index) {
                        $inventory_serial = InventorySerialNumberService::build()->find($serial_numbers[$index]);
                        $inventory_serial->update([
                            'quote_item_id' => $quote_item->id,
                            'sale_id' => $request->sale_id,
                            'sell_at' => Carbon::now(),
                        ]);
                        $inventory_serial->delete();
                    }
                }else{
                    $inventory_item_serials = $inventory_item->serial_numbers;
                    if(!$inventory_item_serials->isEmpty()){
                        foreach (range(0, $quote_item->quantity - 1) as $index) {
                            $inventory_serial = $inventory_item_serials[$index];
                            $inventory_serial->update([
                                'quote_item_id' => $quote_item->id,
                                'sale_id' => $request->sale_id,
                                'sell_at' => Carbon::now(),
                            ]);
                            $inventory_serial->delete();
                        }
                    }
                }
            }
        }

      return  $newQuote->refresh();
    }

    public function syncQuote($request, $ticket)
    {
        $this->normalizeQuote($request);
        $prevQuote = $ticket->quote->first();
        $adjustInventory = $this->shouldAdjustInventory($request);

        if (isset($request->quote)) {
            return $this->handleNewQuote($request, $prevQuote, $ticket, $adjustInventory);
        } else {
            return $this->cleanupPreviousQuote($prevQuote, $ticket, $adjustInventory);
        }
    }

    /**
     * @param $request
     * @return void
     */
    protected function normalizeQuote($request): void
    {
        $request->quote = $request->quote === "null" ? null : $request->quote;
    }

    /**
     * @param $request
     * @return bool
     */
    protected function shouldAdjustInventory($request): bool
    {
        $nextActions = ["start-workorder", "move-to-workorder"];
        return request()->routeIs('work-order.*') || in_array($request->save_next_action, $nextActions);
    }

    /**
     * @param $request
     * @param $prevQuote
     * @param $ticket
     * @param $adjustInventory
     * @return mixed
     */
    protected function handleNewQuote($request, $prevQuote, $ticket, $adjustInventory): mixed
    {
        $newQuote = json_decode($request->quote);
        $specialOrders = [];

        if (isset($prevQuote)) {
            $this->processPreviousQuoteItems($prevQuote, $newQuote, $specialOrders);
            $ticket->quote()->detach($prevQuote);
            $prevQuote?->forceDelete();
        }

        $quote = $this->createQuote($adjustInventory, $prevQuote, $newQuote, $specialOrders);
        $ticket->quote()->sync($quote);

        return $quote;
    }

    /**
     * @param $prevQuote
     * @param $newQuote
     * @param $adjustInventory
     * @param $specialOrders
     * @return void
     */
    protected function processPreviousQuoteItems($prevQuote, $newQuote, &$specialOrders): void
    {
        if(request()->routeIs('work-order.*')){
            $prevQuote->quoteItems->each(function($item) use ($newQuote) {
                $this->updateInventoryIfNeeded($item, $newQuote);
            });
        }
        $this->collectSpecialOrders($prevQuote, $specialOrders);
    }

    /**
     * @param $item
     * @param $newQuote
     * @param $adjustInventory
     * @return void
     */
    protected function updateInventoryIfNeeded($item, $newQuote): void
    {

        if (isset($item->inventory_item) && !$item->special_order) {
            $branchInventory = $this->getBranchInventory($item->inventory_item->branch_inventory);
            $branchInventory->in_stock_quantity += (int)$item->quantity;
            $branchInventory->in_order_quantity -= (int)$item->quantity;
            Helper::updatePhaseStatus($branchInventory, $this->getInventoryStatus($branchInventory));
            $item->delete();
        }
    }

    /**
     * @param $prevQuote
     * @param $specialOrders
     * @return void
     */
    protected function collectSpecialOrders($prevQuote, &$specialOrders): void
    {
        foreach ($prevQuote->quoteItems as $item) {
            if (!is_null($item->special_order)) {
                $specialOrders[] = $item->special_order->id;
            }
        }
    }

    /**
     * @param $prevQuote
     * @param $ticket
     * @param $adjustInventory
     * @return null
     */
    protected function cleanupPreviousQuote($prevQuote, $ticket, $adjustInventory)
    {
        if (isset($prevQuote)) {
            $this->removePreviousQuoteItems($prevQuote, $adjustInventory);
            $ticket->quote()->detach($prevQuote->id);
            $prevQuote->forceDelete();
        }

        return null;
    }

    /**
     * @param $prevQuote
     * @param $adjustInventory
     * @return void
     */
    protected function removePreviousQuoteItems($prevQuote, $adjustInventory): void
    {
        $prevQuote->quoteItems->each(function($item) use ($adjustInventory) {
            if ($item->category != 'Service' && isset($item->inventory_item) && $adjustInventory) {
                $branchInventory = $this->getBranchInventory($item->inventory_item->branch_inventory);
                $branchInventory->in_stock_quantity += (int)$item->quantity;
                $branchInventory->in_order_quantity -= (int)$item->quantity;
                Helper::updatePhaseStatus($branchInventory, $this->getInventoryStatus($branchInventory));
            }
            $item->delete();
        });
    }

    public function checkIfWaitParts($quote){
        if(isset($quote)){
            foreach ($quote->quoteItems as $key => $item){
                if($item->category != 'service' && !(is_null($item->inventory_item))){
                    if($item->needed_quantity > 0 || !is_null($item?->special_order)){
                        return true;
                    }
                    continue;
                };
            }
        }
        return false;
    }


    /**
     * @param $inventory_item
     * @param $item
     * @param $prev_quote_item
     * @return void
     * @throws \Exception
     */
    public function adjustInventoryQuantity($inventory_item, $item, $prev_quote_item = null): void
    {
        $branch_inventory = $this->getBranchInventory($inventory_item?->branch_inventory);
        if (!$branch_inventory) {
            throw new \Exception("Failed to retrieve branch inventory.");
        }

        if(!$item->special_order){
            $branch_inventory->in_order_quantity = $branch_inventory->in_order_quantity + ((int) $item->qty - (int)$prev_quote_item?->quantity);
            $changeInQuantity = (int) $item->qty - ($prev_quote_item ? (int) $prev_quote_item->quantity : 0);
            $branch_inventory->in_stock_quantity -= $changeInQuantity;
        }
//        dd($branch_inventory);

        Helper::updatePhaseStatus($branch_inventory, $this->getInventoryStatus($branch_inventory));
    }

    /**
     * @param $branch_inventory
     * @return mixed
     */
    protected function getBranchInventory($branch_inventory): mixed
    {
        return $branch_inventory->where('business_branch_id', app('branch')->id)->first();
    }

    /**
     * @param $branchInventory
     * @return string
     */
    protected function getInventoryStatus($branchInventory): string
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
    public function adjustInventoryAndQuoteAfterWorkOrder($quote): void
    {
        if(isset($quote)){
            $quote->quoteItems->each(function($item){
                /* Mark SpecialOrder as FINISHED */
                $special_order = $item?->special_order;
                if(!is_null($special_order)){
                    Helper::updatePhaseStatus($special_order, SpecialOrderStatusEnum::FINISHED->value);
                }
                /* Adjust IN_ORDER_QUANTITY of BranchInventory */
                if(!is_null($item->inventory_item)){
                    $branch_inventory = $this->getBranchInventory($item->inventory_item->branch_inventory);
                    if(!is_null($branch_inventory)){
                        $branch_inventory->in_order_quantity = $branch_inventory->in_order_quantity - (int)$item->quantity;
                        Helper::updatePhaseStatus($branch_inventory, $this->getInventoryStatus($branch_inventory));
                    }
                }
                /* Mark QuoteItems as PAID */
                $item->update(['paid' => true]);
            });
        }
    }
}
