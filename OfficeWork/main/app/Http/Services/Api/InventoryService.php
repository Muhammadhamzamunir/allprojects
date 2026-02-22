<?php

namespace App\Http\Services\Api;

use App\Enums\InventoryStatusEnum;
use App\Enums\SpecialOrderStatusEnum;
use App\Http\Services\Database\BrandService;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\InventorySerialNumberService;
use App\Http\Services\Database\SpecialOrderService;
use App\Http\Services\Database\VendorService;
use App\Http\Services\Vendor\S3Service;
use App\Models\Admin\BranchInventory;
use App\Models\Admin\Inventory;
use App\Models\Admin\InventoryItem;
use App\Models\Admin\InventorySerialNumber;
use App\Models\Admin\Vendor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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
     * @return Builder
     */
    public static function query(): Builder
    {
        return Inventory::query();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function getInventories($request): mixed
    {
        $query = self::query()
            ->whereHas('inventory_item', function ($query) use ($request) {
                $query->whereHas('branch_inventory', function ($query)  use ($request){
                    $query->where('status', '!=', 'special order');
                });
            })
            ->latest();

           $inventories =  $query->with(['inventory_item' => function ($query) use ($request) {
               $query->with(['branch_inventory' => function ($query) use ($request) {
                   $query->where('business_branch_id', $request->branch);
               }])->with('serial_numbers');
           }, 'vendor', 'brand', 'tax_class.tax'])->get();
        return $inventories;

    }

    /**
     * @param $request
     * @return LengthAwarePaginator|Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public static function getNeedToOrders($request): \Illuminate\Database\Eloquent\Collection|LengthAwarePaginator|array
    {
        $query = self::query()
            ->where('type', 'product')
            ->whereHas('inventory_item', function ($query) use ($request) {
                $query->where(function ($query) {
                    // Checks for inventory items that either do not have a purchase order
                    // or have a purchase order that is not in 'Draft'
                    $query->whereDoesntHave('purchase_order_item.purchase_order')
                        ->orWhereHas('purchase_order_item.purchase_order', function ($query) {
                            $query->whereIn('status', ['cancelled', 'closed']);
                        });
                })->where(function ($query) use ($request) {
                    // Handle branch inventory conditions
                    $query->whereHas('branch_inventory', function ($query) use ($request) {
                        $query->where('business_branch_id', $request->branch)
                            ->whereRaw('(CAST(level AS SIGNED) - CAST(in_stock_quantity AS SIGNED)) > 0');
                    })->orWhere(function ($query) use ($request) {
                        // Check for special orders with NOT_ORDERED status
                        $query->whereHas('special_order', function ($query) {
                            $query->whereDoesntHave('purchase_order_item.purchase_order')->where('status', SpecialOrderStatusEnum::NOT_ORDERED->value);
                        });
                    });
                })->orWhereHas('special_order', function ($query) use ($request) {
                    // Ensure that IN_STOCK inventory is also captured for special orders
                    $query->whereDoesntHave('purchase_order_item.purchase_order')->where('status', SpecialOrderStatusEnum::NOT_ORDERED->value);
                })->whereHas('branch_inventory', function ($query) use ($request) {
                    $query->where('business_branch_id', $request->branch)
                        ->where('status', InventoryStatusEnum::IN_STOCK->value);
                });
            });

        $query = $query->with(['inventory_item.special_order']);

        if($request->has('count')){
            return $query->paginate((int) $request->input('count', self::$COUNT));
        }
        return $query->get();
    }

    /**
     * @param $request
     * @return Builder[]|\Illuminate\Database\Eloquent\Collection
     */
    public static function lowStockOrders($request): \Illuminate\Database\Eloquent\Collection|array
    {
        $query = self::query()
            ->where('type', 'product')
            ->whereHas('inventory_item', function ($query) use ($request) {
                $query->where(function ($query) {
                    $query->whereDoesntHave('purchase_order_item')
                        ->orWhereHas('purchase_order_item.purchase_order', function ($query) {
                            $query->whereNotIn('status', ['draft']);
                        });

                })->where(function ($query) use ($request) {
                    $query->when(in_array('reorder points', $request->input('report_types', [])), function ($query) use ($request) {
                        $query->whereHas('branch_inventory', function ($query) use ($request) {
                            $query->where('business_branch_id', $request->branch)
                                ->whereRaw('(CAST(level AS SIGNED) - CAST(in_stock_quantity AS SIGNED)) >= 0');
                        });
                    })->orWhere(function ($query) use ($request) {
                        if (in_array('special orders', $request->input('report_types', []))) {
                            $query->whereHas('special_order', function ($query) {
                                $query->where('status', SpecialOrderStatusEnum::NOT_ORDERED->value);
                            });
                        }
                    });
                });
            });

        $query = $query->with([
            'inventory_item.special_order',
            'vendor.client',
        ]);

        return $query->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function getSpecialOrders($request): mixed
    {
        return SpecialOrderService::build()->get($request);
    }


    /**
     * @param $request
     * @return mixed
     */
public static function search($request): mixed
    {
        $query = self::query()->when($request->filled('query'), fn($query) =>
                $query->where('name', 'like', '%'.$request->input('query').'%')
                ->orWhere('uid', 'like', '%'.$request->input('query').'%')
                 ->orWhere('condition', 'like', '%'.$request->input('query').'%')
                ->orWhereHas('inventory_item', function ($query) use ($request) {
                    $query->where('sku', 'like', '%'.$request->input('query').'%')
                        ->orWhere('upc', 'like', '%'.$request->input('query').'%');
                })
                ->orWhereHas('category', function ($query) use ($request) {
                    $query->where('name', 'like', '%'.$request->input('query').'%')
                        ->orWhereHas('parent', function ($parentQuery) use ($request) {
                            $parentQuery->where('name', 'like', '%'.$request->input('query').'%');
                        })
                        ->orWhereHas('children', function ($childQuery) use ($request) {
                            $childQuery->where('name', 'like', '%'.$request->input('query').'%');
                        });
                })
            )->when($request->filled('filters'), function($query) use ($request) {
                $filters = json_decode($request->get('filters'));
                foreach ($filters as $filter){
                    if(!empty($filter->selected)){
                        if($filter->id == 'branches'){
                            $query->whereHas('inventory_item.branch_inventory', function ($query) use ($filter) {
                                $query->whereIn('business_branch_id', $filter->selected);
                            });
                        }
                        if($filter->id == 'status'){
                            $query->where('type','!=', 'service')->whereHas('inventory_item.branch_inventory', function ($query) use ($filter) {
                                $query->whereIn('status', $filter->selected);
                            });
                        }
                        if($filter->id == 'brands'){
                            $query->whereIn('brand_id', $filter->selected);
                        }
                        if($filter->id == 'condition'){
                            $query->whereIn('condition', $filter->selected);
                        }
                        if($filter->id == 'vendors'){
                            $query->whereIn('vendor_id', $filter->selected);
                        }
                        if($filter->id == 'types'){
                            $query->whereIn('type', $filter->selected);
                        }
                        if($filter->id == 'serialized_types' && count($filter->selected) < 2){
                            $query->where('serialized', in_array('serialized', $filter->selected));
                        }
                    }
                }
            })->when($request->filled('categories'), function($query) use ($request) {
                $CategoriesIds = json_decode($request->get('categories'));
                if(!empty($CategoriesIds)){
                    $query->whereIn('inventory_category_id', $CategoriesIds);
                }

            })
        ;

        $inventories =  $query->with(['inventory_item' => function ($query) use ($request) {
            $query->with(['branch_inventory', 'serial_numbers'])->with(['special_order' => function ($query) {
                $query->whereIn('status', ['not ordered']);
            }]);
        }, 'vendor', 'brand', 'tax_class.tax']);

        $count = (int) $request->input('count', self::$COUNT);

        $type = $request->input('paginate_type', 'page');

        if ($type === 'cursor') {
            return $query->latest()->cursorPaginate($count);
        }

        return $inventories->latest()->paginate($count);
    }

    /**
     * @return array[]
     */
    public static function filters(): array
    {
        $branches = BusinessBranchService::query()->get();
        $brands = BrandService::build()->get();
        $vendors = Vendor::get();

        return [
//            [
//                'id' => 'branches',
//                'name' => 'Locations',
//                'options' => $branches->map(function ($branch) {
//                    return [
//                        'value' => $branch->id,
//                        'label' => ucfirst($branch->branch_name),
//                        'checked' => $branch->id === request()->branch
//                    ];
//                })->all()
//            ],
            [
                'id' => 'brands',
                'name' => 'Brands',
                'options' => $brands->map(function ($brand) {
                    return [
                        'value' => $brand->id,
                        'label' => ucfirst($brand->name),
                        'checked' => false
                    ];
                })->all()
            ],
            [
                'id' => 'vendors',
                'name' => 'Vendors',
                'options' => $vendors->map(function ($vendor) {
                    return [
                        'value' => $vendor->id,
                        'label' => ucfirst($vendor->business_name),
                        'checked' => false
                    ];
                })->all()
            ],
            [
                'id' => 'types',
                'name' => 'Types',
                'options' => array_map(function ($type) {
                    return [
                        'value' => $type,
                        'label' => ucfirst($type),
                        'checked' => false
                    ];
                }, ['product', 'service'])
            ],
            [
                'id' => 'status',
                'name' => 'Status',
                'options' => array_map(function ($status) {
                    return [
                        'value' => $status->value,
                        'label' => ucwords($status->value),
                        'checked' => false
                    ];
                }, InventoryStatusEnum::cases())
            ],
            [
                'id' => 'condition',
                'name' => 'Condition',
                'options' => array_map(function ($condition) {
                    return [
                        'value' => $condition['value'],
                        'label' => ucfirst($condition['name']),
                        'checked' => false
                    ];
                }, [
                    ['value' => 'new', 'name' => 'New'],
                    ['value' => 'used', 'name' => 'Used'],
                    ['value' => 'refurbished', 'name' => 'Refurbished'],
                ])
            ],
            [
                'id' => 'serialized_types',
                'name' => 'Serialized Types',
                'options' => array_map(function ($type) {
                    return [
                        'value' => $type,
                        'label' => ucfirst($type),
                        'checked' => false
                    ];
                }, ['serialized', 'non-serialized'])
            ]
        ];

    }

    /**
     * @param $data
     * @return mixed
     */
    public static function store($data): mixed
    {
        $inventory = DB::transaction(function () use ($data) {
            return self::createInventory($data);
        });
        return $inventory->refresh();
    }


    /**
     * @param array $data
     * @return Inventory
     */
    protected static function createInventory(array $data): Inventory
    {
        $data['warranty'] = json_encode($data['warranty']);
        $data['matrix_attributes'] = json_encode($data['matrix_attributes']);
        $data['duration'] = json_encode($data['duration']);
        if (isset($data['tax_class']) && is_array($data['tax_class']) && isset($data['tax_class']['id'])) {
            $data = array_merge($data, ['tax_class_id' => $data['tax_class']['id']]);
        }else{
            $data = array_merge($data, ['tax_class_id' => null]);
        }

        if (isset($data['discount']) && is_array($data['discount']) && isset($data['discount']['id'])) {
            $data = array_merge($data, ['discount_id' => $data['discount']['id']]);
        }else{
            $data = array_merge($data, ['discount_id' => null]);
        }

        if (isset($data['brand']) && is_array($data['brand']) && isset($data['brand']['id'])) {
            $data = array_merge($data, ['brand_id' => $data['brand']['id']]);
        }
        if (isset($data['vendor']) && is_array($data['vendor']) && isset($data['vendor']['id'])) {
            $data = array_merge($data, ['vendor_id' => $data['vendor']['id']]);
        }
        if (isset($data['inventory_unit']) && is_array($data['inventory_unit']) && isset($data['inventory_unit']['id'])) {
            $data = array_merge($data, ['inventory_unit_id' => $data['inventory_unit']['id']]);
        }

        $data['image'] = self::handleImage($data['image']);

        $inventory = self::query()->create($data);
        self::createInventoryItems($data['inventory_item'], $inventory);

        return $inventory->refresh();
    }


    /**
     * @param array $items
     * @param Inventory $inventory
     * @return void
     */
    protected static function createInventoryItems(array $items, Inventory $inventory): void
    {
        foreach ($items as $item) {
            $itemData = array_merge($item, [
                'inventory_id' => $inventory->id,
                'avg_cost' => $item['cost'],
            ]);

            if (isset($item['image'])) {
                $itemData['image'] = self::handleImage($item['image']);
            }
            $inventoryItem = InventoryItem::create($itemData);
            if($inventory->serialized){
                $inventoryItem->serial_numbers = $itemData['serial_numbers'];
            }

            self::createInventoryItemAttributes($itemData['attributes'], $inventoryItem);
            self::createBranchInventories($item['branch_inventory'], $inventoryItem);
        }
    }

    /**
     * @param array $branchInventories
     * @param InventoryItem $inventoryItem
     * @return void
     */
    protected static function createBranchInventories($branchInventory, InventoryItem $inventoryItem): void
    {
        $branchData = array_merge($branchInventory, [
            'inventory_item_id' => $inventoryItem->id,
            'status' => self::branchInventoryStatus((object)$branchInventory),
        ]);

        $branchInventory = BranchInventory::create($branchData);
        foreach ($branchData['pricing_groups'] as $pricingGroup) {
            $branchInventory->pricing_groups()->attach($pricingGroup['pricing_group_id'], [
                'price'           => $pricingGroup['price'],
                'inclusive_price' => 0,
                'markup'          => $pricingGroup['markup'],
                'margin'          => $pricingGroup['margin'],
            ]);
        }

        if((bool)$inventoryItem->inventory->serialized){
            InventorySerialNumberService::build()->storeSerialsForImport($inventoryItem, $branchInventory->in_stock_quantity, $branchInventory->business_branch);
        }
    }

    /**
     * @param $attributes
     * @param InventoryItem $inventoryItem
     * @return void
     */
    protected static function createInventoryItemAttributes($attributes, InventoryItem $inventoryItem): void
    {
        if(!empty($attributes)){
            if(array_key_exists('name', $attributes)){
                $inventoryItem->item_attributes()->create($attributes);
            }else{
                foreach ($attributes as $attribute){
                    $inventoryItem->item_attributes()->create($attribute);
                }
            }
        }
    }

    /**
     * @param $branchInventory
     * @return string
     */
    protected static function branchInventoryStatus($branchInventory): string
    {
        return match (true) {
            $branchInventory->in_stock_quantity <= 0 => InventoryStatusEnum::OUT_OF_STOCK->value,
            $branchInventory->in_stock_quantity <= $branchInventory->level => InventoryStatusEnum::LOW_STOCK->value,
            default => InventoryStatusEnum::IN_STOCK->value,
        };
    }


    /**
     * @param $data
     * @param $inventory
     * @return mixed
     */
    public static function update($data, $inventory): mixed
    {
        DB::transaction(function () use ($data, $inventory) {

            $data['warranty'] = json_encode($data['warranty']);
            $data['matrix_attributes'] = json_encode($data['matrix_attributes']);
            if (isset($data['brand']) && is_array($data['brand']) && isset($data['brand']['id'])) {
                $data = array_merge($data, ['brand_id' => $data['brand']['id']]);
            }
            if (isset($data['vendor']) && is_array($data['vendor']) && isset($data['vendor']['id'])) {
                $data = array_merge($data, ['vendor_id' => $data['vendor']['id']]);
            }

            if (isset($data['tax_class']) && is_array($data['tax_class']) && isset($data['tax_class']['id'])) {
                $data = array_merge($data, ['tax_class_id' => $data['tax_class']['id']]);
            }else{
                $data = array_merge($data, ['tax_class_id' => null]);
            }

            if (isset($data['discount']) && is_array($data['discount']) && isset($data['discount']['id'])) {
                $data = array_merge($data, ['discount_id' => $data['discount']['id']]);
            }else{
                $data = array_merge($data, ['discount_id' => null]);
            }

            if (isset($data['inventory_unit']) && is_array($data['inventory_unit']) && isset($data['inventory_unit']['id'])) {
                $data = array_merge($data, ['inventory_unit_id' => $data['inventory_unit']['id']]);
            }
            $data['image'] = self::handleImage($data['image'], $inventory);
            $inventory->update($data);
            foreach ($data['inventory_item'] as $item) {
                $inventoryItem = InventoryItem::find($item['id']);
                if ($inventory->serialized && !empty($item['serial_numbers'])) {
                    $existingSerialIds = $inventoryItem->serial_numbers->pluck('id')->all();

                    foreach ($item['serial_numbers'] as $serial) {
                        $isNew = empty($serial['id']);

                        $serialData = array_merge($serial, ['inventory_item_id' => $inventoryItem->id,  'warranty' => $inventory->warranty ?? null,]);

                        if ($isNew) {
                            $serialData['business_branch_id'] = request()->header('X-Branch') ?? null;
                        }

                        $updatedSerial = InventorySerialNumber::updateOrCreate(
                            ['id' => $serial['id'] ?? null],
                            $serialData
                        );

                        if (!$isNew && ($key = array_search($serial['id'], $existingSerialIds)) !== false) {
                            unset($existingSerialIds[$key]);
                        }
                    }


                    if (!empty($existingSerialIds)) {
                        InventorySerialNumber::whereIn('id', $existingSerialIds)->delete();
                    }
                }

                $item['image'] = self::handleImage($item['image'], $inventoryItem);
                $inventoryItem = InventoryItem::updateOrCreate(['id' => $item['id']], $item);
                $existingAttributeIds = $inventoryItem->item_attributes->pluck('id')->all();

                if(!empty($item['attributes'])){
//                    dd($item['attributes']);
                    foreach ($item['attributes'] as $attribute){
                        $updatedAttribute = $inventoryItem->item_attributes()->updateOrCreate(['id' => $attribute['id']], $attribute);
                        if (($key = array_search($updatedAttribute->id, $existingAttributeIds)) !== false) {
                            unset($existingAttributeIds[$key]);
                        }
                    }
                }

                foreach ($existingAttributeIds as $id) {
                    $inventoryItem->item_attributes()->where('id', $id)->delete();
                }

                $branchInventory = $item['branch_inventory'];
                $branchInventoryData = array_merge($branchInventory, [
                    'inventory_item_id' => $inventoryItem->id,
                    'status' => self::branchInventoryStatus((object)$branchInventory),
                ]);

                $branchInventory = BranchInventory::updateOrCreate(['id' => $branchInventory['id']], $branchInventoryData);

                $syncData = collect($branchInventoryData['pricing_groups'])
                    ->mapWithKeys(fn($g) => [
                        $g['pricing_group_id'] => [
                            'price'           => $g['price'],
                            'inclusive_price' => 0,
                            'markup'          => $g['markup'],
                            'margin'          => $g['margin'],
                        ],
                    ])
                    ->all();

                $branchInventory->pricing_groups()->sync($syncData);

                $branchInventory->load('pricing_groups');
            }
        });

        return $inventory->refresh();
    }

    /**
     * @param $file
     * @param $inventory
     * @return false|string|null
     */
    protected static function handleImage($file, $inventory = null): bool|string|null
    {
        if(is_null($file)){
            if(!is_null($inventory) && !is_null($inventory->image)){
                S3Service::removeFile(json_decode($inventory->image));
            }
            return null;
        }

        if(!self::isBase64($file['content'])){
            return json_encode($file);
        }

        if(!is_null($inventory) &&!is_null($inventory->image)){
            S3Service::removeFile(json_decode($inventory->image));
        }

        $fileData = $file['content'];
        $fileData = substr($fileData, strpos($fileData, ",") + 1);
        $decodedData = base64_decode($fileData);

        $tenantId = tenant()->id;
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = Str::uuid() . '.' . $extension;

        $env = app()->environment();
        $url = S3Service::uploadFile($decodedData, "{$env}/tenant_{$tenantId}/attachments/{$filename}");

//        Storage::disk('tenant')->put($relativePath, $decodedData);
//        $url = request()->getSchemeAndHttpHost() . "/storage/tenants/".$relativePath;
        return json_encode([
            'name' => $file['name'],
            'type' => $file['type'],
            'size' => $file['size'],
            'content' => $url,
        ]);
    }

    /**
     * @param $string
     * @return bool
     */
    public static function isBase64($string): bool
    {
        // Strip out data URI schema if present (common with base64 encoded images)
        if (strpos($string, ';base64,') !== false) {
            $string = explode(';base64,', $string)[1];
        }

        // Remove all whitespace from the string to ensure accurate regex checking
        $string = preg_replace('/\s+/', '', $string);

        // Check if the string could be base64 encoded
        if (preg_match('/^[a-zA-Z0-9\/\+\=]+$/', $string)) {
            $decoded = base64_decode($string, true);
            // Check if decoding was successful
            if ($decoded !== false) {
                // Encoding and then decoding should match the original cleaned string
                return base64_encode($decoded) === $string;
            }
        }
        return false;
    }

    /**
     * @param $branch
     * @return void
     */
    public static function createBranchInventory($branch): void
    {
        $inventories = Inventory::get();
        $pricingGroups = PricingGroupService::query()->get();
        $inventories->map(function ($inventory) use ($branch, $pricingGroups) {
            $inventory->inventory_item->map( function ($item) use ($branch, $pricingGroups) {
                $mainBranchInventory =  $item->branch_inventories()->whereHas('business_branch', function ($query) use ($branch) {
                    $query->where('main', true);
                })->first();

                $branchInventory = $item->branch_inventories()->create([
                    'point' => (int)$mainBranchInventory->point,
                    'level' => (int)$mainBranchInventory->point,
                    'in_stock_quantity' => 0,
                    'status' => InventoryStatusEnum::OUT_OF_STOCK->value,
                    'business_branch_id' => $branch->id
                ]);

                foreach ($pricingGroups as $pricingGroup) {
                    $cost = (float)$item->cost;
                    $amount = (float)$pricingGroup->amount;
                    $price = $cost * (1 + ($amount / 100));
                    $markup = $cost > 0 ? (($price - $cost) / $cost) * 100 : 0;
                    $margin = $price > 0 ? (($price - $cost) / $price) * 100 : 0;

                    $branchInventory->pricing_groups()->attach($pricingGroup->id, [
                        'price' => $price,
                        'inclusive_price' => 0,
                        'markup' => $markup,
                        'margin' => $margin,
                    ]);
                }

                if((bool)$item->inventory->serialized){
                    InventorySerialNumberService::build()->storeSerialsForImport($item, $branchInventory->in_stock_quantity, $branchInventory->business_branch);
                }
            });
        });
    }

    /**
     * @param $pricingGroup
     * @return void
     */
    public static function createBranchInventoryPrice($pricingGroup): void
    {
        $inventories = Inventory::get();

        $inventories->map(function ($inventory) use ($pricingGroup) {
            $inventory->inventory_item->map( function ($item) use ($pricingGroup) {
                 $item->branch_inventories->map(function ($branchInventory) use ($pricingGroup, $item) {
                     $cost = (float)$item->cost;
                     $amount = (float)$pricingGroup->amount;
                     $price = $cost * (1 + ($amount / 100));
                     $markup = $cost > 0 ? (($price - $cost) / $cost) * 100 : 0;
                     $margin = $price > 0 ? (($price - $cost) / $price) * 100 : 0;

                     $branchInventory->pricing_groups()->attach($pricingGroup->id, [
                         'price' => $price,
                         'inclusive_price' => 0,
                         'markup' => $markup,
                         'margin' => $margin,
                     ]);
                 });
            });
        });
    }

    /**
     * @param $pricingGroup
     * @return void
     */
    public static function updateBranchInventoryPrice($pricingGroup): void
    {
        $inventories = Inventory::get();

        $inventories->map(function ($inventory) use ($pricingGroup) {
            $inventory->inventory_item->map(function ($item) use ($pricingGroup) {
                $item->branch_inventories->map(function ($branchInventory) use ($pricingGroup, $item) {
                    $cost = (float)$item->cost;
                    $amount = (float)$pricingGroup->amount;
                    $price = $cost * (1 + ($amount / 100));
                    $markup = $cost > 0 ? (($price - $cost) / $cost) * 100 : 0;
                    $margin = $price > 0 ? (($price - $cost) / $price) * 100 : 0;

                    $branchInventory->pricing_groups()->updateExistingPivot($pricingGroup->id, [
                        'price' => $price,
                        'inclusive_price' => 0,
                        'markup' => $markup,
                        'margin' => $margin,
                    ]);
                });
            });
        });
    }

    /**
     * @param $pricingGroup
     * @return void
     */
    public static function deleteBranchInventoryPrice($pricingGroup): void
    {
        $inventories = Inventory::get();

        $inventories->map(function ($inventory) use ($pricingGroup) {
            $inventory->inventory_item->map(function ($item) use ($pricingGroup) {
                $item->branch_inventories->map(function ($branchInventory) use ($pricingGroup) {
                    $branchInventory->pricing_groups()->detach($pricingGroup->id);
                });
            });
        });
    }

    public function createMiscellaneousInventory($data)
    {
        $inventory = self::query()->create([
            'name' => data_get($data, 'name'),
            'item_type' => 'inventory',
            'serialized' => false,
            'condition' => data_get($data, 'condition', 'new'),
            'type' => 'product',
            'inventory_type' => 'single'
        ]);

        $inventory_item = $inventory->inventory_item()->create([
            'sku' => data_get($data, 'sku'),
            'cost' => abs(data_get($data, 'cost', 0)),
            'avg_cost' => abs(data_get($data, 'cost', 0)),
        ]);

        $business_branches = BusinessBranchService::build()->getCurrentBusinessBranches() ?? [];
        foreach ($business_branches as $key => $business_branch){
            $in_stock_quantity = 0;
            if($business_branch->id == branch()->id){
                $in_stock_quantity = 1;
            }
            $branchInventory = $inventory_item->branch_inventory()->create([
                'point' => 0,
                'level' => 0,
                'in_stock_quantity' => $in_stock_quantity,
                'in_order_quantity' => 0,
                'status' => InventoryStatusEnum::OUT_OF_STOCK->value,
                'business_branch_id' => $business_branch->id
            ]);

            $pricingGroups = PricingGroupService::query()->get();

            foreach ($pricingGroups as $pricingGroup){
                $markup = $pricingGroup->amount;
                $cost = abs((float)(data_get($data, 'price', 0)));
                $price = $cost * (1 + ($markup / 100));
                $margin = $price > 0 ? (($price - $cost) / $price) * 100 : 0;

                $branchInventory->pricing_groups()->attach($pricingGroup->id, [
                    'price' => $price,
                    'inclusive_price' => 0,
                    'markup' => $markup,
                    'margin' => $margin,
                ]);
            }

        }

        return $inventory_item;
    }

    /**
     * Get or generate serial numbers for inventory
     * 
     * @param array $data
     * @return array
     */
    public static function getOrGenerateSerialNumbers(array $data): array
    {
        $quantity = (int) data_get($data, 'quantity', 0);
        $branchInventoryId = data_get($data, 'branch_inventory_id');
        
        // If no branch_inventory_id provided, generate new serial numbers
        if (!$branchInventoryId) {
            return self::generateNewSerialNumbers($data, $quantity);
        }
        
        // Get the inventory item through branch inventory
        $branchInventory = BranchInventory::find($branchInventoryId);
        
        if (!$branchInventory || !$branchInventory->inventory_item_id) {
            return [];
        }
        
        // Get existing serial numbers for this inventory item
        $existingSerials = InventorySerialNumber::where('inventory_item_id', $branchInventory->inventory_item_id)
            ->where('business_branch_id', $branchInventory->business_branch_id)
            ->whereNull('quote_item_id') // Only get unassigned serials
            ->orderBy('created_at', 'asc')
            ->get();
        
        $existingCount = $existingSerials->count();
        
        // If requested quantity is less than or equal to existing, return only the first N
        if ($quantity <= $existingCount) {
            return $existingSerials->take($quantity)->map(function($serial) {
                return [
                    'id' => $serial->id,
                    'serial_number' => $serial->serial_number
                ];
            })->values()->toArray();
        }
        
        // If requested quantity is more than existing, return all existing + generate new ones
        $formattedSerialNumbers = $existingSerials->map(function($serial) {
            return [
                'id' => $serial->id,
                'serial_number' => $serial->serial_number
            ];
        })->toArray();
        
        // Calculate how many new serial numbers we need
        $neededCount = $quantity - $existingCount;
        
        // Generate additional serial numbers
        $newSerialData = [
            'quantity' => $neededCount,
            'type' => data_get($data, 'type', 'product'),
            'template' => data_get($data, 'template'),
        ];
        
        $newSerialNumbers = generateSerialNumber($newSerialData);
        
        // Format and merge new serial numbers
        if (is_array($newSerialNumbers)) {
            $newFormatted = array_map(function($serialNumber) {
                return [
                    'id' => null,
                    'serial_number' => $serialNumber
                ];
            }, $newSerialNumbers);
            $formattedSerialNumbers = array_merge($formattedSerialNumbers, $newFormatted);
        } else {
            $formattedSerialNumbers[] = [
                'id' => null,
                'serial_number' => $newSerialNumbers
            ];
        }
        
        return $formattedSerialNumbers;
    }
    
    /**
     * Generate new serial numbers
     * 
     * @param array $data
     * @param int $quantity
     * @return array
     */
    protected static function generateNewSerialNumbers(array $data, int $quantity): array
    {
        if ($quantity <= 0) {
            return [];
        }
        
        $serialNumbers = generateSerialNumber($data);
        
        // Format response to include id and serial_number fields
        if (is_array($serialNumbers)) {
            return array_map(function($serialNumber) {
                return [
                    'id' => null,
                    'serial_number' => $serialNumber
                ];
            }, $serialNumbers);
        }
        
        return [
            [
                'id' => null,
                'serial_number' => $serialNumbers
            ]
        ];
    }

}
