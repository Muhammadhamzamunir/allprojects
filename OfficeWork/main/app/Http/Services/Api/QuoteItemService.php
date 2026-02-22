<?php

namespace App\Http\Services\Api;

use App\Enums\InventoryStatusEnum;
use App\Enums\PurchaseOrderStatusEnum;
use App\Enums\SpecialOrderStatusEnum;
use App\Facades\Helper;
use App\Http\Services\Database\InventoryItemService;
use App\Http\Services\Database\InventorySerialNumberService;
use App\Http\Services\Database\SpecialOrderService;
use App\Http\Services\Database\SaleService;
use App\Http\Services\Api\RMAService;
use App\Models\Admin\FaultItem;
use App\Models\Admin\InventoryItem;
use App\Models\Admin\PurchaseOrderItem;
use App\Models\Admin\Quote;
use App\Models\Admin\QuoteItem;
use App\Models\Admin\SpecialOrder;
use App\Models\Admin\TaxClass;
use App\Models\Admin\WorkOrder;
use App\Models\Api\RefundItem;
use App\Models\Admin\Sale;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuoteItemService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return QuoteItem::query();
    }

    /**
     * @return QuoteItemService
     */
    public static function query(): QuoteItemService
    {
        return new self();
    }

    /**
     * @param array $data
     * @return mixed
     * @throws \Throwable
     */
    public function create(array $data): mixed
    {
        DB::transaction(function () use ($data, &$quote) {
            $qty = (int) data_get($data, 'quantity', 1);

            $inventoryItem = InventoryItemService::query()->find(data_get($data, 'inventory_item_id'));

            $availableQty = ['needed_qty' => $qty, 'reserved_qty' => 0];
            $pricingGroup = null;
            $discountData = null;
            $taxData = [
                'taxable' => false,
                'taxes' => [],
                'tax_amount' => 0
            ];
            $subtotal = 0;
            $incomingDiscountData = data_get($data, 'discount_data');
            $incomingTaxData = data_get($data, 'tax_data');
            $inventoryDiscount = null;
            $inventoryTaxClass = null;
            $inventoryTaxable = false;

            $faultItem = null;
            $sale = null;
            $quotable = null;

            $faultItemId = data_get($data, 'fault_item_id');
            $saleId = data_get($data, 'sale_id');
            $isEstimate = false;
            $isSale = false;

            if ($faultItemId) {
                $faultItem = FaultItem::query()->findOrFail($faultItemId);
                $quotable = $faultItem;
                $isEstimate = $faultItem?->workOrder?->type === 'Estimate';
            } elseif ($saleId) {
                $sale = SaleService::query()->getSale($saleId);
                if (!$sale) {
                    throw (new ModelNotFoundException())->setModel(Sale::class, [$saleId]);
                }
                $quotable = $sale;
                $isEstimate = true;
                $isSale = true;
            } else {
                throw new \InvalidArgumentException('Either fault_item_id or sale_id must be provided.');
            }


            if ($inventoryItem) {
                $branchInventory = $inventoryItem->branch_inventory;
                $inStock = (int) ($branchInventory->in_stock_quantity ?? 0);
                
                // Only deduct inventory if not an Estimate or is Sale
                if ($branchInventory) {
                    if(!$isEstimate){
                        $branchInventory->in_stock_quantity -= $qty;
                        $branchInventory->in_order_quantity += $qty;
                    }else if($isSale){
                        $branchInventory->in_stock_quantity -= $qty;
                    }                  

                    Helper::updatePhaseStatus($branchInventory, $this->getInventoryStatus($branchInventory));
                }
                
                $availableQty = $this->availableQty($qty, $inStock);

                $pricingGroup = $branchInventory->pricing_groups()
                    ->where('default', true)->first()
                    ?: $branchInventory->pricing_groups()->first();

                data_set($data, 'price', $pricingGroup->pivot->price);

                $inventory = $inventoryItem->inventory;

                data_set($data, 'name', $inventory->name);
                data_set($data, 'type', $inventory->type);
                data_set($data, 'cost',  $inventoryItem->cost);

                $inventoryDiscount = $inventory->discount;
                $inventoryTaxClass = $inventory->tax_class;
                $inventoryTaxable = $inventory->taxable;
            }
            if (data_get($data, 'refurbish')) {
                $qty = -1 * $qty;
            }

            $subtotal = (int) $qty * (float) data_get($data, 'price', 0);

            if (data_get($incomingDiscountData, 'discount_id')) {
                $discount = DiscountService::build()->findOrFail(data_get($incomingDiscountData, 'discount_id'));
                $discount_amount = $this->getDiscount($discount, $subtotal);
                $subtotal -= $discount_amount;
                $discountData = [
                    'discount_id' => $discount->id,
                    'discount_amount' => $discount_amount
                ];
            } elseif ($inventoryDiscount) {
                $discount_amount = $this->getDiscount($inventoryDiscount, $subtotal);
                $subtotal -= $discount_amount;
                $discountData = [
                    'discount_id' => $inventoryDiscount->id,
                    'discount_amount' => $discount_amount
                ];
            }

            if ($incomingTaxData && data_get($incomingTaxData, 'taxable')) {
                $tax_class_id = data_get($incomingTaxData, 'taxes.0.tax_class_id');
                $taxClass = $tax_class_id ? TaxClass::query()->find($tax_class_id) : null;
                $taxData = $taxClass ? $this->getTax($taxClass, $subtotal) : $incomingTaxData;
                if (business_setting('tax_in_price') == 'inclusive') {
                    $subtotal += $taxData['tax_amount'];
                }
            } elseif ($inventoryTaxable && $inventoryTaxClass) {
                $taxData = $this->getTax($inventoryTaxClass, $subtotal);
                if (business_setting('tax_in_price') == 'inclusive') {
                    $subtotal += $taxData['tax_amount'];
                }
            }

            $quote = $quotable->quote ?: $quotable->quote()->create([
                'business_branch_id' => branch()->id,
            ]);


            $quoteItem = $quote->quoteItems()->create([
                'name'                => data_get($data, 'name'),
                'category'            => data_get($data, 'category', 'product'),
                'type'                => data_get($data, 'type', 'product'),
                'quantity'            => $qty,
                'needed_quantity'     => $availableQty['needed_qty'],
                'reserved_quantity'   => $availableQty['reserved_qty'],
                'price'               => (float) data_get($data, 'price', 0),
                'discount'            => $discountData ? json_encode($discountData) : null,
                'tax'                 => $taxData ? json_encode($taxData) : null,
                'subtotal'            => (float) $subtotal,
                'cost'                => (float) data_get($data, 'cost', 0),
                'parent_id'           => data_get($data, 'parent_id'),
                'pricing_group_id'    => $pricingGroup?->id,
                'inventory_item_id'   => $inventoryItem?->id,
                'business_branch_id'  => branch()->id,
            ]);

            if ($inventoryItem && $inventory->serialized) {
                $availableSerials = $inventoryItem->serial_numbers()
                    ->whereNull('quote_item_id')
                    ->take($qty)
                    ->get();

                if ($availableSerials->count() >= $qty) {
                    foreach ($availableSerials as $serial) {
                        $serial->update(['quote_item_id' => $quoteItem->id]);
                    }
                }
            }

            $this->handleRefurbish($data, $quoteItem);
        });


        return $quote->refresh();
    }

    /**
     * @param array $data
     * @return mixed
     * @throws \Throwable
     */
    public function createSubItems(array $data): mixed
    {
        $quote = null;
        foreach (data_get($data, 'items', []) as $item) {
            $quote = $this->create($item);
        }
        return $quote->refresh();
    }

    /**
     * @param array $data
     * @return mixed
     * @throws \Throwable
     */
    public function createMiscellaneousItem(array $data): mixed
    {
        DB::transaction(function () use ($data, &$quote) {
           if(data_get($data, 'add_to_inventory')) {
               $inventoryItem = InventoryService::build()->createMiscellaneousInventory($data);
               data_set($data, 'inventory_item_id', $inventoryItem->id);
               data_set($data, 'category', 'product');
           }

            $quote_item_id = data_get($data, 'id');
           if(is_null($quote_item_id)){
               $quote = $this->create($data);
           }else{
               $quoteItem = self::build()->findOrFail($quote_item_id);
               if($quoteItem){
                   $quote = $this->update($data, $quoteItem);
               }
           }

        });
        return  $quote->refresh();
    }

    /**
     * @param array $data
     * @param QuoteItem $quote_item
     * @return Quote|mixed
     * @throws \Throwable
     */
    public function update(array $data, QuoteItem $quote_item): mixed
    {
        return DB::transaction(function () use ($data, $quote_item) {

            $qty = (int) data_get($data, 'quantity', 1);
            $prevQty = (int) $quote_item->quantity;

            $inventoryItem   = $quote_item->inventory_item;
            $branchInventory = $inventoryItem?->branch_inventory;
            $availableQty = [
                'reserved_qty' => $quote_item->reserved_quantity,
                'needed_qty'   => $quote_item->needed_quantity
            ];
//            dd($qty, $availableQty, $branchInventory->in_stock_quantity, $branchInventory->in_order_quantity);

            // Skip inventory calculations for miscellaneous items or service type
            $incomingCategory = data_get($data, 'category', $quote_item->category);
            $incomingType = data_get($data, 'type', $quote_item->type);
            if ($incomingCategory === 'miscellaneous' || $incomingType === 'service') {
                $availableQty['reserved_qty'] = 0;
                $availableQty['needed_qty'] = 0;

                if(data_get($data, 'refurbish')){
                    $qty  = -1 * $qty;
                }
                $subtotal = (int)$qty * data_get($data, 'price', 0);

                $discountData = data_get($data, 'discount_data', 0);
                if ($discountData) {
                    $discount = DiscountService::build()->findOrFail($discountData['discount_id']);
                    $discount_amount = $this->getDiscount($discount, $subtotal);
                    $subtotal = $subtotal - $discount_amount;
                    $discountData = [
                        'discount_id' => $discount->id,
                        'discount_amount' => $discount_amount
                    ];
                }

                $taxData = data_get($data, 'tax_data', [
                    'taxable' => false,
                    'taxes' => [],
                    'tax_amount' => 0
                ]);

                if ($taxData['taxable']) {
                    $tax_class_id = $taxData['taxes'][0]['tax_class_id'] ?? null;
                    $taxClass = TaxClass::query()->find($tax_class_id);
                    $taxData = $this->getTax($taxClass, $subtotal);
                    if (business_setting('tax_in_price') == 'inclusive') {
                        $subtotal += $taxData['tax_amount'];
                    }
                }else{
                    $taxData = [
                        'taxable' => false,
                        'taxes' => [],
                        'tax_amount' => 0
                    ];
                }

                $quote_item->update([
                    'name'                => data_get($data, 'name', $quote_item->name),
                    'category'            => $incomingCategory,
                    'type'                => $incomingType,
                    'quantity' => $qty,
                    'needed_quantity' => 0,
                    'reserved_quantity' => 0,
                    'cost' => data_get($data, 'cost', $quote_item->cost),
                    'pricing_group_id' => data_get($data, 'pricing_group_id'),
                    'price' => data_get($data, 'price', 0),
                    'subtotal' => $subtotal,
                    'discount' => $discountData ? json_encode($discountData) : null,
                    'tax' => $taxData ? json_encode($taxData) : null,
                    'inventory_item_id'   => data_get($data, 'inventory_item_id', $inventoryItem?->id),
                    'user_id' => data_get($data, 'employee_id'),
                    'note' => data_get($data, 'note'),
                ]);
                // For these categories, we intentionally do not touch branch inventory
                return $quote_item->quote->refresh();
            }

            /** =========================
             *  HANDLE INVENTORY CHANGES
             *  ========================= */
            // Check if this is an Estimate - if so, skip inventory deduction
            $faultItem = $quote_item->quote->quotable;
            $isEstimate = $faultItem instanceof FaultItem && $faultItem->workOrder?->type === 'Estimate';
            
            $branchInventoryExists = $branchInventory && $qty !== $prevQty;
            $shouldMutateBranchInventory = $branchInventoryExists
                && !data_get($data, 'special_order')
                && !$isEstimate;

            if ($branchInventoryExists) {
                $inStock = (int) ($branchInventory->in_stock_quantity ?? 0);
                $inOrder = (int) ($branchInventory->in_order_quantity ?? 0);
                $diff = $qty - $prevQty;
                $previousReserved = (int) $availableQty['reserved_qty'];

                // --- When increasing quantity ---
                if ($diff > 0) {
                    // Treat previously reserved units as still available to this line
                    $availableStockForLine = max(0, $inStock + $previousReserved);

                    // Reserve what we can from immediately available stock
                    $newReserved = min($availableStockForLine, $qty);
                    $availableQty['reserved_qty'] = $newReserved;

                    // Anything beyond available stock becomes needed
                    $availableQty['needed_qty'] = max(0, $qty - $newReserved);

                    if ($shouldMutateBranchInventory) {
                        // Reduce stock by the full difference (this can go negative)
                        $branchInventory->in_stock_quantity = $inStock - $diff;
                        $branchInventory->in_order_quantity = $inOrder + $diff;
                    }
                }
                // --- When decreasing quantity ---
                elseif ($diff < 0) {
                    $release = abs($diff);

                    // Reduce needed first
                    $releaseFromNeeded = min($availableQty['needed_qty'], $release);
                    $availableQty['needed_qty'] -= $releaseFromNeeded;
                    $remainingToRelease = $release - $releaseFromNeeded;

                    // Then reduce reserved with whatever remains
                    if ($remainingToRelease > 0) {
                        $releaseFromReserved = min($availableQty['reserved_qty'], $remainingToRelease);
                        $availableQty['reserved_qty'] -= $releaseFromReserved;
                    }

                    if ($shouldMutateBranchInventory) {
                        // Always improve stock position by the total release amount
                        $branchInventory->in_stock_quantity = $inStock + $release;
                        $branchInventory->in_order_quantity = max(0, $inOrder - $release);
                    }
                }

                if ($shouldMutateBranchInventory) {
                    $branchInventory->save();
                }
            }

                if(data_get($data, 'refurbish')){
                    $qty  = -1 * $qty;
                }
                $subtotal = (int)$qty * data_get($data, 'price', 0);

                $discountData = data_get($data, 'discount_data', 0);
                if ($discountData) {
                    $discount = DiscountService::build()->findOrFail($discountData['discount_id']);
                    $discount_amount = $this->getDiscount($discount, $subtotal);
                    $subtotal = $subtotal - $discount_amount;
                    $discountData = [
                        'discount_id' => $discount->id,
                        'discount_amount' => $discount_amount
                    ];
                }

                $taxData = data_get($data, 'tax_data', [
                    'taxable' => false,
                    'taxes' => [],
                    'tax_amount' => 0
                ]);

                if ($taxData['taxable']) {
                    $tax_class_id = $taxData['taxes'][0]['tax_class_id'] ?? null;
                    $taxClass = TaxClass::query()->find($tax_class_id);
                    $taxData = $this->getTax($taxClass, $subtotal);
                    if (business_setting('tax_in_price') == 'inclusive') {
                        $subtotal += $taxData['tax_amount'];
                    }
                }else{
                    $taxData = [
                        'taxable' => false,
                        'taxes' => [],
                        'tax_amount' => 0
                    ];
                }

                /** =========================
                 *  UPDATE QUOTE ITEM
                 *  ========================= */
                $quote_item->update([
                    'name'                => data_get($data, 'name', $quote_item->name),
                    'category'            => data_get($data, 'category', $quote_item->category),
                    'type'                => data_get($data, 'type', $quote_item->type),
                    'quantity' => $qty,
                    'needed_quantity' => $availableQty['needed_qty'],
                    'reserved_quantity' => $availableQty['reserved_qty'],
                    'cost' => data_get($data, 'cost', $quote_item->cost),
                    'pricing_group_id' => data_get($data, 'pricing_group_id'),
                    'price' => data_get($data, 'price', 0),
                    'subtotal' => $subtotal,
                    'discount' => $discountData ? json_encode($discountData) : null,
                    'tax' => $taxData ? json_encode($taxData) : null,
                    'inventory_item_id'   => data_get($data, 'inventory_item_id', $inventoryItem?->id),
                    'user_id' => data_get($data, 'employee_id'),
                    'note' => data_get($data, 'note'),
                ]);

                /** =========================
                 *  HANDLE SPECIAL ORDERS
                 *  ========================= */
                $this->handleSpecialOrder($data, $quote_item, $branchInventory);

                /** =========================
                 *  HANDLE SERIALIZED ITEMS
                 *  ========================= */
                $this->handleSerializedItems($data, $quote_item, $inventoryItem);

                /** =========================
                 *  UPDATE INVENTORY STATUS
                 *  ========================= */
                if ($branchInventory) {
                    Helper::updatePhaseStatus($branchInventory, $this->getInventoryStatus($branchInventory));
                }

                /** =========================
                 *  HANDLE Refurbish ITEMS
                 *  ========================= */
                $this->handleRefurbish($data, $quote_item);

                return $quote_item->quote->refresh();
        });
    }

    /**
     * @param array $data
     * @param QuoteItem $quote_item
     * @return mixed
     */
    public function handleRefurbish(array $data, QuoteItem $quote_item): mixed
    {
        if(!is_null(data_get($data, 'refurbish'))){
            $refurbish = RefurbishService::build()->updateOrCreate(['id' => data_get($data, 'refurbish.id'), 'quote_item_id' => $quote_item->id],[
                'status' => data_get($data, 'refurbish.status'),
                'prev_cost' => (float)$quote_item->cost,
                'business_branch_id' => branch()->id,
            ]);

            return $refurbish->refresh();
        }
        return null;
    }

    /**
     * @param array $data
     * @param QuoteItem $quote_item
     * @param $branch_inventory
     * @return void
     */
    public function handleSpecialOrder(array $data, QuoteItem $quote_item, $branch_inventory): void
    {
        $specialOrder = $quote_item->special_order;

        if (data_get($data, 'special_order')) {
            $quantity = (int) data_get($data, 'quantity', 0);

            if ($specialOrder) {
                $prevQty = (int) $specialOrder->qty;
                $diff = $quantity - $prevQty;

                if ($diff !== 0) {
                    $specialOrder->update(['qty' => $quantity]);
                    $purchaseOrderItem = $specialOrder->purchase_order_item;
                    if ($purchaseOrderItem) {
                        $this->updatePurchaseOrderItem($purchaseOrderItem, $diff);
                        $branch_inventory->purchase_order_quantity = max(0, $branch_inventory->purchase_order_quantity + $diff);
                    }

                    $branch_inventory->special_order_quantity = max(0, $branch_inventory->special_order_quantity + $diff);
                }

                $branch_inventory->save();
            } else {
                SpecialOrderService::build()->create([
                    'qty' => $quantity,
                    'quote_item_id' => $quote_item->id,
                    'inventory_item_id' => $quote_item->inventory_item->id,
                    'business_branch_id' => branch()->id,
                ]);

                // Update branch inventory counts
                $branch_inventory->in_stock_quantity += $quote_item->reserved_quantity;
                $branch_inventory->special_order_quantity += $quantity;
                $branch_inventory->in_order_quantity = max(0, $branch_inventory->in_order_quantity - $quote_item->reserved_quantity);
                $branch_inventory->save();

                $quote_item->quote->update([
                    'need_attention' => true
                ]);
            }
        }else{
            if($specialOrder){
                $qty = (int) $specialOrder->qty;
                $specialOrder->delete();

                $branch_inventory->special_order_quantity = max(0, $branch_inventory->special_order_quantity - $qty);
                $branch_inventory->save();
            }
        }
    }

    /**
     * @param array $data
     * @param QuoteItem $quote_item
     * @param $inventoryItem
     * @return void
     */
    private function handleSerializedItems(array $data, QuoteItem $quote_item, $inventoryItem): void
    {
        // Exit early if item is not serialized or no inventory record
        if (!$inventoryItem || !$inventoryItem->inventory?->serialized) {
            return;
        }

        $serial_numbers = data_get($data, 'serial_numbers', []);

        // Extract serial IDs if array of objects
        if (isset($serial_numbers[0]) && is_array($serial_numbers[0])) {
            $serial_numbers = array_column($serial_numbers, 'id');
        }

        $previousSerials = $quote_item->serial_numbers->pluck('id')->toArray();

        // Find differences
        $toRemove = array_diff($previousSerials, $serial_numbers);
        $toAdd    = array_diff($serial_numbers, $previousSerials);

        // Remove serials no longer linked
        foreach ($toRemove as $serial_id) {
            $serial = InventorySerialNumberService::query()->find($serial_id);
            if ($serial) {
                $serial->update([
                    'quote_item_id' => null,
                    'sale_id' => null,
                    'sell_at' => null,
                ]);
            }
        }

        // Add new serials
        foreach ($toAdd as $serial_id) {
            $serial = InventorySerialNumberService::query()->find($serial_id);
            if ($serial) {
                $serial->update([
                    'quote_item_id' => $quote_item->id,
                ]);
            }
        }
    }

    /**
     * @param $discount
     * @param $subtotal
     * @return float|int|mixed|void
     */
    public function getDiscount($discount, $subtotal)
    {
        if($discount->type === '$'){
            return $discount->amount;
        }

        if($discount->type === '%'){
            return ($discount->amount/100) * $subtotal;
        }
    }

    /**
     * @param $taxClass
     * @param $subtotal
     * @return array
     */
    public function getTax($taxClass, $subtotal): array
    {
        $tax_amount = 0.0;
        $applied_taxes = [];

        if($taxClass){
            $price   = (float) $subtotal;
            $rate = $taxClass->tax[0]->pivot->rate;
            $lineTax = ($rate / 100) * $price;

            $tax_amount += $lineTax;
            $applied_taxes[] = [
                'tax_id' => null,
                'tax_class_id' => $taxClass->id,
                'name' => sprintf(
                    '%s @ %s%% - $%0.2f',
                    $taxClass->name,
                    rtrim(rtrim(number_format((float) $rate, 2, '.', ''), '0'), '.'),
                    abs($lineTax)
                ),
                'rate' => (float) $rate,
                'amount' => round(abs($lineTax), 2),
            ];

            return [
                'taxable' => true,
                'taxes' => $applied_taxes,
                'tax_amount' => $tax_amount
            ];
        }

        $taxes = \App\Http\Services\Database\TaxService::build()->get();
        foreach($taxes as $tax){
            $amt  = (float) data_get($tax, 'amount', 0);
            $type = (string) data_get($tax, 'type', '%');
            $name = (string) data_get($tax, 'name', 'Tax');

            if ($type === '%') {
                $line = ($amt / 100) * $subtotal;
                $label = rtrim(rtrim(number_format($amt, 2, '.', ''), '0'), '.') . '%';
            } elseif ($type === '$') {
                // keep sign consistent for refunds (negative subtotal)
                $line = ($subtotal < 0 ? -1 : 1) * $amt;
                $label = '$' . number_format($amt, 2, '.', '');
            } else {
                continue; // unknown type
            }

            $tax_amount += $line;

            $applied_taxes[] = [
                'tax_id' => $tax->id,
                'tax_class_id' => null,
                'name' => sprintf('%s @ %s - $%0.2f', $name, $label, abs($line)),
                'rate' =>  round(abs($amt), 2),
                'amount' => round(abs($line), 2),
            ];
        }

        return [
            'taxable' => true,
            'taxes' => $applied_taxes,
            'tax_amount' => $tax_amount
        ];
    }

    /**
     * @param $qty
     * @param $in_stock_qty
     * @return array
     */
    private function availableQty($qty, $in_stock_qty): array
    {
        // No stock at all
        if ($in_stock_qty <= 0) {
            return [
                'needed_qty' => $qty,
                'reserved_qty' => 0,
            ];
        }

        // Requested more than available stock
        if ($qty > $in_stock_qty) {
            return [
                'needed_qty' => $qty - $in_stock_qty, // still needed
                'reserved_qty' => $in_stock_qty,     // whatever stock is left
            ];
        }

        // Requested is less than or equal to stock
        return [
            'needed_qty' => 0,    // fully covered by stock
            'reserved_qty' => $qty,
        ];
    }

    /**
     * @param $data
     * @param QuoteItem $quoteItem
     * @return int|mixed
     * @throws \Throwable
     */
    public function delete($data, QuoteItem $quoteItem): mixed
    {
        return DB::transaction(function () use ($data, $quoteItem) {
            $user = Auth::user();
            $quote = $quoteItem->quote;

            $logAction = function ($label, $description) use ($quote, $user, $quoteItem) {
                Helper::Log($quote->quotable, 'log', [
                    "action" => "quote_item",
                    "label" => $label,
                    "created_by" => $user,
                    "description" => $description,
                ]);
            };

            // Process children first with the same restock/RMA logic
            $children = $quoteItem->children;
            if ($children->isNotEmpty()) {
                foreach ($children as $child) {
                    $this->processQuoteItemDeletion($data, $child, $logAction);
                }
            }

            // Now process the parent item
            return $this->processQuoteItemDeletion($data, $quoteItem, $logAction);
        });
    }

    /**
     * Process the deletion of a single quote item with inventory management
     * 
     * @param $data
     * @param QuoteItem $quoteItem
     * @param callable $logAction
     * @return int
     */
    private function processQuoteItemDeletion($data, QuoteItem $quoteItem, callable $logAction): int
    {
        // Case 1: Miscellaneous item
        if ($quoteItem->category === 'miscellaneous') {
            return $this->deleteQuoteItem($quoteItem, $logAction, 'removed miscellaneous', false);
        }

        $inventoryItem = $quoteItem->inventory_item;
        if (!$inventoryItem) {
            return $this->deleteQuoteItem($quoteItem, $logAction, 'removed', false);
        }

        $type   = data_get($data, 'type'); // 're-stock' | 'rma'
        $qty    = (int) data_get($data, 'quantity', 0);
        $reason = data_get($data, 'reason');

        $branchInventory = $inventoryItem->branch_inventory()
            ->lockForUpdate()
            ->first();

        if (!$branchInventory) {
            return $this->deleteQuoteItem($quoteItem, $logAction, 'removed', false);
        }

        $onOrder        = (int) $branchInventory->in_order_quantity;
        $reservedByItem = (int) ($quoteItem->reserved_quantity ?? 0);
        $neededByItem   = (int) ($quoteItem->needed_quantity ?? 0);
        $totalByItem    = $reservedByItem + $neededByItem;
        
        // The reversible quantity should be the minimum of what's on order and what the item actually needs
        $reversible = min($totalByItem, $onOrder);

        if ($reversible <= 0) {
            return $this->deleteQuoteItem($quoteItem, $logAction, 'removed', false);
        }

        if ($type === 're-stock') {
            // Add the full reversible amount back to stock
            $branchInventory->in_stock_quantity += $reversible;
            
            // Reduce the on-order quantity by the total reversible amount
            $branchInventory->in_order_quantity = max(0, $branchInventory->in_order_quantity - $reversible);
            $branchInventory->save();

            if ((bool) ($inventoryItem->inventory->serialized ?? false)) {
                $this->clearSerialNumbers($quoteItem, $inventoryItem);
            }

            $logAction($quoteItem->name, "restocked ".$quoteItem->type);
        } elseif ($type === 'rma') {
            // For RMA, we don't return to stock, we mark as pending return
            $branchInventory->pending_returns_quantity += $reversible;
            $branchInventory->in_order_quantity = max(0, $branchInventory->in_order_quantity - $reversible);
            $branchInventory->save();

            RMAService::create([
                'qty'                => $reversible,
                'reason'             => $reason,
                'inventory_item_id'  => $inventoryItem->id,
                'business_branch_id' => $branchInventory->business_branch_id
                    ?? optional($branchInventory->business_branch)->id,
            ]);

            $logAction($quoteItem->name, "created RMA for ".$quoteItem->type);
        } else {
            return $this->deleteQuoteItem($quoteItem, $logAction, 'removed', false);
        }

        Helper::updatePhaseStatus($branchInventory, $this->getInventoryStatus($branchInventory));

        if ($quoteItem->special_order) {
            $specialOrder = $quoteItem->special_order;
            $quantity = (int) $specialOrder->qty;

            if ($specialOrder->purchase_order_item) {
                $this->updatePurchaseOrderItem($specialOrder->purchase_order_item, -$quantity);
            }

            $branchInventory->special_order_quantity = max(0, $branchInventory->special_order_quantity - $quantity);
            $branchInventory->purchase_order_quantity = max(0, $branchInventory->purchase_order_quantity - $quantity);
            $branchInventory->save();

            $logAction($quoteItem->name, 'removed special order item #' .$specialOrder->uid);
            $specialOrder->delete();
        }

        return $this->deleteQuoteItem($quoteItem, $logAction, 'removed', false);
    }

    /**
     * Helper method to delete a quote item and refresh the quote
     * 
     * @param QuoteItem $quoteItem
     * @param callable $logAction
     * @param string $description
     * @param bool $deleteChildren Whether to delete children (true) or assume they're already processed (false)
     * @return int
     */
    private function deleteQuoteItem(QuoteItem $quoteItem, callable $logAction, string $description = 'removed', bool $deleteChildren = true): int
    {
        $quote = $quoteItem->quote;
        
        // Only delete children if they haven't been processed yet
        if ($deleteChildren) {
            $quoteItem->children()->delete();
        }
        
        $logAction($quoteItem->name, $description . ' ' . $quoteItem->type);
        $quoteItem->delete();
        
        app(\App\Observers\Api\QuoteItemObserver::class)->refreshQuote($quote);
        return 1;
    }

    /**
     * @param $request
     * @param $model
     * @return mixed
     */
    public function store($request, $model = null): mixed
    {
        $quote = $request->input('quote');
        $newQuote = Quote::updateOrCreate(['id' => $request->input('quote.id')], [
            'tax' => (float) $quote['tax'],
            'discount' => (float) $quote['discount'],
            'subtotal' => (float) $quote['subtotal'],
            'total' => (float) $quote['total'],
            'profit' => (float) $quote['profit'],
            'business_branch_id' => $request->branch
        ]);

        $needAttention = false;

        foreach ($quote['items'] as $item){
            $parent = $this->storeQuoteItem($request, $item, $newQuote, $model);
            if(count($item['children']) > 0){
                foreach ($item['children'] as $child){
                    $child['parent_id'] = $parent->id;
                    $this->storeQuoteItem($request, $child, $newQuote, $model);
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
            if ($inventory_item && !$item['special_order'] && $model->type !== 'Estimate'){
                $pre_quote_item = $newQuote->nestedQuoteItems()->where('id', $item['id'])->first();
                if ($model->wasChanged(['type'])){
                    $quantity = ((int)$item['quantity'] + $removed_quantity) - ((int)$pre_quote_item?->reserved_quantity ?? 0) + ((int)$pre_quote_item?->special_order?->qty ?? 0);
                }else{
                    $quantity = ((int)$item['quantity'] + $removed_quantity) - ((int)$pre_quote_item?->quantity ?? 0) + ((int)$pre_quote_item?->special_order?->qty ?? 0);
                }
                if($quantity !== 0){
                    $branch_inventory = $inventory_item->branch_inventory;
                    $branch_inventory->in_stock_quantity -= $quantity;
                    if($model instanceof WorkOrder){
                        $branch_inventory->in_order_quantity += $quantity;
                    }
                    Helper::updatePhaseStatus($branch_inventory, $this->getInventoryStatus($branch_inventory));
                }
            }
        }

        $needed_quantity =  0;
        $reserved_quantity =  0;
        if($model->type !== 'Estimate'){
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
            'business_branch_id' => $request->branch,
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

        // Check if this is an Estimate - if so, skip inventory operations
        $faultItem = $quoteItem->quote->quotable;
        $isEstimate = $faultItem instanceof FaultItem && $faultItem->workOrder?->type === 'Estimate';
        
        if ($isEstimate) {
            return 0;
        }

        $inventoryItem = $quoteItem->inventory_item;
        $branchInventory = $inventoryItem->branch_inventory;

        if($delete_attribute) {
            if ('re-stock' === $delete_attribute['type']) {
                $branchInventory->in_stock_quantity += (int)$delete_attribute['quantity'];
                $branchInventory->in_order_quantity -= (int)$delete_attribute['quantity'];
                $branchInventory->save();
                
                if ($inventoryItem->inventory->serialized) {
                    $this->clearSerialNumbers($quoteItem, $inventoryItem);
                }
            } else if ('rma' === $delete_attribute['type']) {
                $branchInventory->pending_returns_quantity += (int)$delete_attribute['quantity'];
                $branchInventory->in_order_quantity -= (int)$delete_attribute['quantity'];
                $branchInventory->save();
                
                RMAService::create([
                    'qty' => (int)$delete_attribute['quantity'],
                    'reason' => $delete_attribute['reason'],
                    'inventory_item_id' => $inventoryItem->id,
                    'business_branch_id' => $branchInventory->business_branch->id
                ]);
            }
            Helper::updatePhaseStatus($branchInventory, $this->getInventoryStatus($branchInventory));

            if($item['special_order']){
                $this->handleSpecialOrder($item, $quoteItem, $branchInventory);
            }

            return (int)$delete_attribute['quantity'];
        }
    }

    /**
     * @param PurchaseOrderItem $purchaseOrderItem
     * @param int $quantity
     * @return void
     */
    private function updatePurchaseOrderItem(PurchaseOrderItem $purchaseOrderItem, int $quantity): void
    {
        $purchaseOrderItem->order_qty = max(0, $purchaseOrderItem->order_qty + $quantity);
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
        // Check if this is an Estimate - if so, skip inventory operations
        $faultItem = $quote->quotable;
        $isEstimate = $faultItem instanceof FaultItem && $faultItem->workOrder?->type === 'Estimate';
        
        foreach ($quote->nestedQuoteItems as $item){
            $inventory_item = InventoryItemService::query()->find($item->inventory_item_id);
            if($item->category == 'product' && !$isEstimate){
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
        // Check if this is an Estimate - if so, skip inventory operations
        $faultItem = $quote->quotable;
        $isEstimate = $faultItem instanceof FaultItem && $faultItem->workOrder?->type === 'Estimate';
        
        if ($isEstimate) {
            return;
        }
        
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
