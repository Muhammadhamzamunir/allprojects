<?php

namespace App\Http\Services\Database;

use App\Enums\InventoryStatusEnum;
use App\Models\Admin\BranchInventory;
use App\Models\Admin\Inventory;
use App\Models\Admin\InventoryItem;
use App\Models\Admin\InventoryItemAttribute;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InventoryService
{

    public static int $COUNT = 10;
    /**
     * @return InventoryService
     */
    public static function build(): InventoryService
    {
        return new self();
    }

    /**
     * @return Inventory
     */
    public static function query(): Inventory
    {
        return new Inventory();
    }

    /**
     * @param $item
     * @return bool
     */
    public function checkItemTransferPurchaseOrder($item): bool
    {
        if(app('branch')->main){
           return !$this->checkItemPurchaseOrder($item)->isEmpty();
        }else{
            return !$this->checkItemTransfer($item)->isEmpty();
        }
    }

    public function checkItemTransfer($item)
    {
        return $item->inventory_transfer_item->where(function ($transfer_item){
            return $transfer_item->inventory_transfer->business_branch_id ==  app('branch')->id;
        });
    }

    public function checkItemPurchaseOrder($item)
    {
        return $item->purchase_order_item->map(function ($purchase_order_item){
            return $purchase_order_item->purchase_order->business_branch_id ==  app('branch')->id;
        });
    }

    /**
     * @return LengthAwarePaginator
     */
    public function getInventories():LengthAwarePaginator
    {
        return $this->query()
            ->whereHas('inventory_item', function ($query) {
                $query->whereHas('branch_inventory', function ($query) {
                    $query->where('business_branch_id', app('branch')->id)
                        ->where('status', '!=', 'special order');
                });
            })
            ->latest()
            ->paginate(self::$COUNT);

//        return $this->transformInventories($inventories, app('branch'));
    }

    public function getInventoriesWithoutPaginator($request)
    {
        return $this->query()
            ->whereHas('inventory_item', function ($query) {
                $query->whereHas('branch_inventory', function ($query) {
                    $query->where('business_branch_id', app('branch')->id)
                        ->where('status', '!=', 'special order');
                });
            })
            ->latest()->get();
    }

    /**
     * @param $name
     * @param $type
     * @return mixed
     */
    public function findInventory($name): mixed
    {
        return $this->query()->where([
            ['name', '=', $name],
        ])->first();
    }

    public function removeInventoryDiscountTax($attribute, $discount_id)
    {
        $inventories =  $this->query()->where($attribute, $discount_id)->get();
        foreach ($inventories as $inventory){
            $inventory->$attribute = null;
            $inventory->update();
        }
    }

    /**
     * @param $request
     * @return mixed
     */
    public function createInventory($request)
    {
        DB::transaction(function () use ($request, &$inventory) {
            $imageName = null;
            if ($request->has('image')) {
                $imageName = Carbon::now()->format('Y-m-d_His') . '.' . $request->image->getClientOriginalExtension();
                $request->image->move(public_path().'/images/inventory/', $imageName);
            }

            // Get Attributes
            $request_matrix_data = json_decode($request->matrix_data);

            $inventory = Inventory::updateOrCreate(['id' => $request->inventory_id ],
                $request->except(['_token', 'serialized', 'image', 'discounts_allowed', 'taxable']) + [
                    'matrix_attributes' => ($request->inventory_type == "inventory_item" ? null : json_encode($request_matrix_data?->attributes)),
                    'serialized' => $request->has('serialized'),
                    'image' => $imageName,
                    'discounts_allowed' => $request->has('discounts_allowed'),
                    'taxable' => $request->has('taxable')
                ]
            );

            $categories = InventoryCategoryService::build()->find($request->category);
            $inventory->categories()->sync(collect($categories)->pluck('id')->toArray());

            $business_branches = BusinessBranchService::build()->getCurrentBusinessBranches();
            if($request->inventory_type == "inventory_item"){
                $inventory_item = InventoryItem::updateOrCreate([
                    'inventory_id' => $inventory->id,
                    'cost' => (float)$request->cost,
                    'avg_cost' => (float)$request->cost,
                    'upc' => $request->upc_number,
                    'ean' => $request->ean,
                    'sku' => $request->sku,
                    'manufacturer_sku' => $request->manufacturer_sku,
                ]);

                $quantities = json_decode($request->quantities);
                $pricing = json_decode($request->pricing);
                $status = InventoryStatusEnum::SPECIAL_ORDER->value;
                foreach ($business_branches as $branch){
                    $branch_name = strtolower($branch->branch_name);
                    $branch_quantity = $quantities->{$branch_name};
                    $branch_price = $pricing->{$branch_name};

                    if ($request->has('quantities')){
                        if((int)$branch_quantity->in_stock != 0){
                            if ((int)$branch_quantity->in_stock >= (int)$branch_quantity->point) {
                                $status = InventoryStatusEnum::IN_STOCK->value;
                            } else {
                                $status = InventoryStatusEnum::LOW_STOCK->value;
                            }
                        }else{
                            $status = InventoryStatusEnum::OUT_OF_STOCK->value;
                        }
                    }

                    BranchInventory::create([
                        'point' => $branch_quantity?->point ?? 0,
                        'level' => $branch_quantity?->level ?? 0,
                        'in_stock_quantity' => $branch_quantity?->in_stock ?? 0,
                        'status' => $status,
                        'price' => (float)$branch_price->price,
                        'markup' => (float)$branch_price->markup,
                        'margin' => (float)$branch_price->margin,
                        'inventory_item_id' => $inventory_item?->id,
                        'business_branch_id' => $branch->id
                    ]);
                }

            }else{
                foreach($request_matrix_data?->data as $item){

                    $inventory_item = InventoryItem::create([
                        'inventory_id' => $inventory->id,
                        'purchase_price' => (float)$item->{'purchase_($)'},
                        'sale_price' => (float)$item->{'sale_($)'},
                        'upc' => $item->upc,
                        'sku' => $item->sku,
                        'serialized_sku' => false
                    ]);

                    foreach ($business_branches as $branch){
                        BranchInventory::create([
                            'min_quantity' => $branch->id == app('branch')->id ?  (int)$item->minimum_qty : 0,
                            'in_stock_quantity' => $branch->id == app('branch')->id ? (int)$item->qty : 0,
                            'status' => $branch->id == app('branch')->id ? ((int)$item->qty == 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : ( (int)$item->qty > (int)$item->minimum_qty ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value)) : InventoryStatusEnum::OUT_OF_STOCK->value,
                            'inventory_item_id' => $inventory_item?->id,
                            'business_branch_id' => $branch->id
                        ]);
                    }

                    $item_attributes = collect($request_matrix_data->attributes)->keys()->intersect(collect($item)->keys());
                    foreach ($item_attributes as $attribute){
                        InventoryItemAttribute::create([
                            'attr_name' => str_replace('_', ' ', $attribute),
                            'attr_val' => $item->$attribute,
                            'inventory_item_id' => $inventory_item->id,
                        ]);
                    }
                }
            }

        });
        return $inventory->refresh();
    }

    /**
     * @param $item
     * @return mixed
     */
    public function storeInventory($item): mixed
    {
        DB::transaction(function () use ($item, &$inventory) {

            $inventory = Inventory::create([
                'type' => $item->category,
                'category' => "None",
                'name' => $item->item,
                'serialized' => "false",
                'status' => strtolower($item->status),
                'taxable' => false,
                'inventory_type' => 'inventory_item'
            ]);

            $inventory_item = InventoryItem::updateOrCreate([
                'cost' => (float)$item->item_cost,
                'inventory_id' => $inventory->id,
            ]);

            $business_branches = BusinessBranchService::build()->getCurrentBusinessBranches();
            foreach ($business_branches as $branch){
                BranchInventory::create([
                    'in_order_quantity' => (int) $item->qty,
                    'status' => InventoryStatusEnum::OUT_OF_STOCK->value,
                    'price' => (float) $item->price,
                    'inventory_item_id' => $inventory_item?->id,
                    'business_branch_id' => $branch->id
                ]);
            }
        });
        return $inventory->refresh();
    }


    /**
     * @param Request $request
     * @param Inventory $inventory
     * @return Inventory
     */
    public function updateInventory(Request $request, Inventory $inventory): Inventory
    {
        DB::transaction(function () use ($request, &$inventory) {
            $imageName = $inventory->image;
            if ($request->has('image')) {
                $imageName = Carbon::now()->format('Y-m-d_His') . '.' . $request->image->getClientOriginalExtension();
                if ($inventory->image){
                    unlink(public_path('/images/inventory/'.$inventory->image));
                }
                $request->image->move(public_path().'/images/inventory/', $imageName);
            }

            // Get Attributes
            $request_matrix = json_decode($request->matrix_data);

            $request_matrix_attributes = collect($request_matrix?->attributes);
            $inventory_matrix_attributes = collect(json_decode($inventory->matrix_attributes, true));

             $inventory->update(
                $request->except(['_token', 'serialized', 'image', 'discounts_allowed', 'taxable']) + [
                    'matrix_attributes' => ($request->inventory_type == "inventory_item" ? null :  json_encode($request_matrix?->attributes)),
                    'image' => $imageName,
                    'serialized' => $request->has('serialized'),
                    'discounts_allowed' => $request->has('discounts_allowed'),
                    'taxable' => $request->has('taxable')
                ]
            );

            $categories = InventoryCategoryService::build()->find($request->category);
            $inventory->categories()->sync(collect($categories)->pluck('id')->toArray());

            /* For Simple Inventory */
            if($request->inventory_type == "inventory_item"){
                $inventory_item = $inventory->inventory_item->first();
                $inventory_item->update([
                    'inventory_id' => $inventory->id,
                    'cost' => (float)$request->cost,
                    'upc' => $request->upc_number,
                    'ean' => $request->ean,
                    'sku' => $request->sku,
                    'manufacturer_sku' => $request->manufacturer_sku,
                ]);

                $quantities = json_decode($request->quantities);
                $pricing = json_decode($request->pricing);
                $status = InventoryStatusEnum::SPECIAL_ORDER->value;

                if (app('branch')->main){
                    $business_branches = BusinessBranchService::build()->getCurrentBusinessBranches();
                    foreach ($business_branches as $branch){
                        $branchName = strtolower($branch->branch_name);
                        $branch_price = $pricing->{$branchName};
                        $branch_quantity = $quantities->{$branchName};
                        if ($request->has('quantities')){
                            if((int)$branch_quantity->in_stock != 0){
                                if ((int)$branch_quantity->in_stock >= (int)$branch_quantity->point) {
                                    $status = InventoryStatusEnum::IN_STOCK->value;
                                } else {
                                    $status = InventoryStatusEnum::LOW_STOCK->value;
                                }
                            }else{
                                $status = InventoryStatusEnum::OUT_OF_STOCK->value;
                            }
                        }
                        $branch_inventory = $inventory_item->branch_inventory->where('business_branch_id', $branch->id)->first();

                        $branch_inventory->update([
                            'point' => $branch_quantity?->point ?? 0,
                            'level' => $branch_quantity?->level ?? 0,
                            'in_stock_quantity' => $branch_quantity?->in_stock ?? 0,
                            'status' => $status,
                            'price' => (float)$branch_price->price,
                            'markup' => (float)$branch_price->markup,
                            'margin' => (float)$branch_price->margin,
                            'inventory_item_id' => $inventory_item?->id,
                            'business_branch_id' => $branch->id
                        ]);
                    }
                }else{
                    $branch = app('branch');
                    $branch_inventory = $inventory_item->branch_inventory->where('business_branch_id', $branch->id)->first();
                    $branchName = $branch->branch_name;
                    $branch_price = $pricing->{$branchName};
                    $branch_inventory->update([
                        'point' => $branch_quantity?->point ?? 0,
                        'level' => $branch_quantity?->level ?? 0,
                        'in_stock_quantity' => $branch_quantity?->in_stock ?? 0,
                        'status' => $status,
                        'price' => (float)$branch_price->price,
                        'markup' => (float)$branch_price->markup,
                        'margin' => (float)$branch_price->margin,
                        'inventory_item_id' => $inventory_item?->id,
                        'business_branch_id' => $branch->id
                    ]);
                }

            }else{
                /* for Matrix Inventory*/
                $inventory_items = $inventory->inventory_item;
                $inventory_items_count = $inventory_items->count();
                $request_matrix_data = $request_matrix?->data;

                /* create new Item*/
                if(count($request_matrix_data) > $inventory_items_count){

                    $duplicates = collect($request_matrix_data)->groupBy('id')->filter(function ($group) {
                        return $group->count() > 1;
                    });

                    foreach ($duplicates as $duplicate) {
                        foreach ($duplicate as $key => $item) {

                            if ($key == 0 ) continue;
                            $inventory_item = InventoryItem::create([
                                'inventory_id' => $inventory->id,
                                'purchase_price' => (float)$item->{'purchase_($)'},
                                'sale_price' => (float)$item->{'sale_($)'},
                                'upc' => $item->upc,
                                'sku' => $item->sku,
                                'serialized_sku' => false
                            ]);

                            $business_branches = BusinessBranchService::build()->getCurrentBusinessBranches();
                            foreach ($business_branches as $branch){
                                BranchInventory::create([
                                    'min_quantity' => $branch->id == app('branch')->id ?  (int)$item->minimum_qty : 0,
                                    'in_stock_quantity' => $branch->id == app('branch')->id ? (int)$item->qty : 0,
                                    'status' => $branch->id == app('branch')->id ? ((int)$item->qty == 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : ( (int)$item->qty > (int)$item->minimum_qty ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value)) : InventoryStatusEnum::OUT_OF_STOCK->value,
                                    'inventory_item_id' => $inventory_item?->id,
                                    'business_branch_id' => $branch->id
                                ]);
                            }
                            $item_attributes = collect($request_matrix->attributes)->keys()->intersect(collect($item)->keys());
                            foreach ($item_attributes as $attribute){
                                InventoryItemAttribute::create([
                                    'attr_name' => str_replace('_', ' ', $attribute),
                                    'attr_val' => str_replace('_', ' ', $item->$attribute),
                                    'inventory_item_id' => $inventory_item->id,
                                ]);
                            }
                        }
                    }
                }

                /* Inventory Items which are not available in Request but stored in Inventory*/
                $ids = collect($inventory_items)->pluck('id')->diff(collect($request_matrix_data)->pluck('id'))->toArray();
                $inventory_items = $inventory_items->filter(function ($item) use ($ids) {
                    if(in_array($item->id, $ids)){
                        $item->delete();
                        return false;
                    }
                    return true;
                });

                $inventory_items->each(function ($item, $key) use ($request_matrix, $request_matrix_data, $inventory_matrix_attributes, $request_matrix_attributes){
                     if (!isset($request_matrix_data[$key])){
                        return false;
                     }
                    /* UPDATE => Branch Inventory Item*/
                     $item->update([
                            'purchase_price' => (float)$request_matrix_data[$key]->{'purchase_($)'},
                            'sale_price' => (float)$request_matrix_data[$key]->{'sale_($)'},
                            'upc' => $request_matrix_data[$key]->upc,
                            'sku' => $request_matrix_data[$key]->sku,
                            'serialized_sku' => false
                        ]);
                    $branch_inventory = $item->branch_inventory->where('business_branch_id',app('branch')->id)->first();
                    /* UPDATE => Branch Inventory*/
                    $branch_inventory->update([
                        'min_quantity' => (int)$request_matrix_data[$key]->minimum_qty,
                        'in_stock_quantity' => (int)$request_matrix_data[$key]->qty,
                        'inventory_item_id' => $item?->id,
                        'status' => (int)$request_matrix_data[$key]->qty == 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : (((int)$request_matrix_data[$key]->qty > (int)$request_matrix_data[$key]->minimum_qty) ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value),
                    ]);

                    $attributes = $request_matrix?->attributes;
                    foreach (collect($attributes)->keys() as $innerKey => $attribute){
                        $item_attribute =  $item->item_attributes->where('attr_name', str_replace('_', ' ', $attribute))->first();
                        if (isset($item_attribute)){
                            /* UPDATE => Existing matrix attributes of inventory_item*/
                            $item_attribute->attr_val = str_replace('_', ' ', $request_matrix_data[$key]?->$attribute);
                            $item_attribute->update();
                        }else{
                            /* CREATE => New matrix attributes of inventory_item*/
                            InventoryItemAttribute::create([
                                'attr_name' => str_replace('_', ' ', $attribute),
                                'attr_val' => str_replace('_', ' ', $request_matrix_data[$key]?->$attribute),
                                'inventory_item_id' => $item->id,
                            ]);
                        }
                    }

                    /* REMOVE => Matrix Variants which are not available in Request but stored in Inventory*/
                    $matrix_diff_variants = $inventory_matrix_attributes->diffKeys($request_matrix_attributes);
                    foreach($matrix_diff_variants as $variant => $variant_val){
                        $item_attribute =  $item->item_attributes->where('attr_name', $variant)->first();
                        $item_attribute->delete();
                    }
                });

            }

        });
        return $inventory->refresh();
    }

    public function onlineOrderInventory($request){
        $inventory = $this->query()->where('id', $request->inventory_id)->first();

        DB::transaction(function () use ($request, &$inventory) {
            $inventory_item = $inventory->inventory_item->first();
            $inventory_item->update([
                'inventory_id' => $inventory->id,
                'purchase_price' => (float)$request->purchase_price,
                'sale_price' => (float)$request->sale_price,
            ]);

            $branch_inventory = $inventory_item->branch_inventory->where('business_branch_id',app('branch')->id)->first();
            InventoryOnlineOrderService::query()->create($request->merge(['branch_inventory_id' => $branch_inventory->id]));
        });
        return $inventory->refresh();
    }

    /**
     * @param $items
     * @return Collection
     */
    public function getTransferBranches($items): Collection
    {
        return InventoryItemService::query()->whereIn('id', collect($items)->pluck('item_id')->toArray())->get()->map(function ($item, $key) use ($items){
           return  $item->branch_inventory->filter(function ($branchInventory) use ($key, $items){
               return  ($branchInventory->business_branch->id != app('branch')->id) && ($branchInventory->in_stock_quantity > (int)$items[$key]->qty);
           });
        })->flatten()->map(function ($branchInventory){
            return $branchInventory->business_branch;
        })->unique();
    }

    /**
     * @param $branch
     * @return void
     */
    public function adjustInventoryforNewBraanch($branch): void
    {
       $inventories = Inventory::get();
       $inventories->each(function ($inventory) use ($branch){
           $inventory->inventory_item->each(function ($inventory_item) use ($branch){
               $main_branch_inventory = $inventory_item->branch_inventory->filter(function ($branch){
                  return $branch->business_branch->main;
               })->first();
               BranchInventory::create([
                   'min_quantity' => 0,
                   'in_stock_quantity' => 0,
                   'status' => InventoryStatusEnum::OUT_OF_STOCK->value,
                   'price' => $main_branch_inventory?->price,
                   'markup' => $main_branch_inventory?->markup,
                   'margin' => $main_branch_inventory?->margin,
                   'inventory_item_id' => $inventory_item?->id,
                   'business_branch_id' => $branch->id
               ]);
           });

       });
    }

    /**
     * @param $request
     * @return LengthAwarePaginator
     */
    public function search($request):LengthAwarePaginator
    {
            $query = $this->query()->whereHas('inventory_item', function ($query) use ($request) {
                $query->whereHas('branch_inventory', function ($query) use ($request) {
                    $query->where('business_branch_id', $request->branch)
                        ->when($request->filled('status'), fn($query) =>
                        $query->where('status', $request->input('status'))
                        );
                })->when($request->filled('sku'), fn($query) =>
                    $query->where('sku', $request->sku)
                );
            })->when($request->filled('name'), fn($query) =>
                $query->where('name', 'like', '%'.$request->input('name').'%')
            )->when($request->filled('item_type'), fn($query) =>
                $query->where('type', $request->item_type)
            )->when($request->filled('brand_id'), fn($query) =>
                $query->where('brand_id', $request->brand_id)
            )->when($request->filled('category'), fn($query) =>
                $query->where('category', 'like', '%'.$request->input('category').'%')
            )->when(!$request->has('matrix_item'), fn($query) =>
                $query->where('inventory_type', 'inventory_item')
            )->when($request->filled('serialized'), fn($query) =>
                $query->where('serialized', $request->serialized)
            )->when($request->filled('vendor'), fn($query) =>
                $query->where('vendor_id', $request->vendor)
            )->latest();

        $branchId = $request->branch;
        $inventories =  $query->with(['inventory_item' => function ($query) use ($branchId) {
            $query->with(['branch_inventory' => function ($query) use ($branchId) {
                $query->where('business_branch_id', $branchId);
            }])->with(['special_order' => function ($query) {
                $query->whereIn('status', ['not ordered']);
            }])->with('serial_numbers');
        }, 'vendor', 'brand', 'tax_class.tax'])->paginate(self::$COUNT);
        return $inventories;
    }

    /**
     * @param $inventories
     * @param $request
     * @return LengthAwarePaginator
     */
    protected function transformInventories($inventories, $branch): LengthAwarePaginator
    {
        $transformedData = $inventories->getCollection()->map(function ($inventory) use ($branch){
            // Transform each item as needed
            $inventory_item = $inventory->inventory_item->first();
            $branch_inventory = $inventory_item?->branch_inventory->where('business_branch_id',  $branch)->first();
            return [
                'inventory' => $inventory,
                'inventory_item' => $inventory_item,
                'branch_inventory' => $branch_inventory,
                'discount' => $inventory->discount,
                'tax' => $inventory->tax,
            ];
        });

        return $inventories->setCollection($transformedData);
    }
}
