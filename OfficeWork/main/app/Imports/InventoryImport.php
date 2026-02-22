<?php

namespace App\Imports;

use App\Enums\InventoryStatusEnum;
use App\Http\Services\Api\InventoryUnitService;
use App\Http\Services\Api\PricingGroupService;
use App\Http\Services\Database\BrandService;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\InventoryCategoryService;
use App\Http\Services\Database\InventorySerialNumberService;
use App\Http\Services\Database\InventoryService;
use App\Http\Services\Database\TaxService;
use App\Http\Services\Database\VendorService;
use App\Http\Services\Api\ClientService;
use App\Models\Api\ClientBusiness;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\RemembersRowNumber;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class InventoryImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure
{
    use RemembersRowNumber, Importable, SkipsFailures;

    protected $failures = [];

    protected $errors = [];

    /**
     * @return array[]
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:inventories,name'
            ],
            'sku' => [
                'nullable',
                'string',
                'max:255',
                'unique:inventory_items,sku'
            ],
            'm_sku' => [
                'nullable',
                'string',
                'max:255',
                'unique:inventory_items,sku'
            ],
            'upc' => [
                'nullable',
                'digits_between:11,18',
                'unique:inventory_items,upc'
            ],
            'ean' => [
                'nullable',
                'digits:13',
                'unique:inventory_items,ean'
            ],
            'vendor_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'vendor_cost' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,2'
            ],
            'brand' => [
                'nullable',
                'string',
                'max:255',
            ],
            'unit' => [
                'nullable',
                'string',
                'max:255',
            ],
            'condition' => [
                'nullable',
                'string',
                'in:new,used,refurbished'
            ],
            'cost_default' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,2'
            ],
            'price_default' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,2'
            ],
            'type_item' => [
                'nullable',
                'string',
                'in:product,bundle,assembly,service'
            ],
            'inventory_type' => [
                'nullable',
                'string',
                'in:single,matrix'
            ],
            'serialized' => [
                'nullable',
                'boolean'
            ],
            'taxable' => [
                'nullable',
                'boolean'
            ],
            'tax_class' => [
                'nullable',
                'string',
                'max:255',
            ],
            'discounts_allowed' => [
                'nullable',
                'boolean'
            ],
            'warranty' => [
                'nullable',
                'json'
            ],
            'category' => [
                'nullable',
                'string',
                'max:255',
            ],
            'sub_category_1' => [
                'nullable',
                'string',
                'max:255',
            ],
            'sub_category_2' => [
                'nullable',
                'string',
                'max:255',
            ],
            'location1_reorder_point' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'location1_inventory_level' => [
                'nullable',
                'integer',
                'min:0'
            ],
            'location1_inventory_in_stock' => [
                'nullable',
                'integer',
                'min:0'
            ]
        ];
    }

    /**
     * @return string[]
     */
    public function customValidationMessages(): array
    {
        return [
            'name.required' => 'The name field is required in row :attribute.',

            'sku.string' => 'The SKU must be a valid string in row :attribute.',
            'sku.unique' => 'The SKU has already been taken in row :attribute.',

            'm_sku.string' => 'The M SKU must be a valid string in row :attribute.',
            'm_sku.unique' => 'The M SKU has already been taken in row :attribute.',

            'upc.digits' => 'The UPC must be exactly 12 digits in row :attribute.',
            'upc.unique' => 'The UPC has already been taken in row :attribute.',

            'ean.string' => 'The EAN must be a valid string in row :attribute.',
            'ean.unique' => 'The EAN has already been taken in row :attribute.',

            'vendor_name.string' => 'The vendor name must be a valid string in row :attribute.',

            'vendor_cost.numeric' => 'The vendor cost must be a numeric value in row :attribute.',
            'vendor_cost.min' => 'The vendor cost must be at least 0 in row :attribute.',

            'brand.string' => 'The brand must be a valid string in row :attribute.',

            'condition.string' => 'The brand must be a valid string in row :attribute.',

            'cost_default.numeric' => 'The default cost must be a numeric value in row :attribute.',
            'cost_default.min' => 'The default cost must be at least 0 in row :attribute.',

            'type_item.in' => 'The type (item) must be one of: single, bundle, assembly, service in row :attribute.',
            'inventory_type.in' => 'The inventory type must be one of: single, multiple in row :attribute.',

            'serialized.boolean' => 'The serialized field must be true or false in row :attribute.',

            'warranty.json' => 'The warranty field must contain valid JSON in row :attribute.',

            'location1_reorder_point.integer' => 'The reorder point must be an integer in row :attribute.',
            'location1_reorder_point.min' => 'The reorder point must be at least 0 in row :attribute.',

            'location1_inventory_level.integer' => 'The inventory level must be an integer in row :attribute.',
            'location1_inventory_level.min' => 'The inventory level must be at least 0 in row :attribute.',

            'location1_inventory_in_stock.integer' => 'The inventory in stock must be an integer in row :attribute.',
            'location1_inventory_in_stock.min' => 'The inventory in stock must be at least 0 in row :attribute.',
        ];
    }

    /**
     * @param array $row
     * @return Model|Model[]|null
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function model(array $row): array|Model|null
    {
       $tax = TaxService::query()->first($row['tax_class']);
        $brand = null;
        $vendor = null;
        $unit = null;
        if (isset($row['brand']) && !empty($row['brand'])) {
            $brand = BrandService::query()->firstOrCreate($row['brand']);
        }
        if (isset($row['vendor_business_name']) && !empty($row['vendor_business_name'])) {
            // Parse vendor_name to get first and last name
            $firstName = null;
            $lastName = null;
            if (isset($row['vendor_name']) && !empty($row['vendor_name'])) {
                $nameParts = explode(' ', $row['vendor_name']);
                $firstName = trim($nameParts[0] ?? '');
                $lastName = trim($nameParts[1] ?? '');
            }
            
            // Create vendor with business name and personal names
            $vendorData = [
                'business_name' => $row['vendor_business_name'],
                'type' => 'business'
            ];
            
            if ($firstName) {
                $vendorData['first_name'] = $firstName;
            }
            if ($lastName) {
                $vendorData['last_name'] = $lastName;
            }
            
            $vendor = VendorService::build()->firstOrCreate($vendorData);
            
            // Check if Client already exists for this vendor
            $existingClient = ClientService::build()
                ->where('clientable_id', $vendor->id)
                ->where('clientable_type', $vendor->getMorphClass())
                ->first();
            
            if (!$existingClient) {
                // Create or find ClientBusiness
                $clientBusiness = ClientBusiness::query()->firstOrCreate(
                    ['name' => $row['vendor_business_name']]
                );
                
                // Create Client and associate with the ClientBusiness
                ClientService::build()->create([
                    'type'             => 'supplier',
                    'clientable_id'    => $vendor->id,
                    'clientable_type'  => $vendor->getMorphClass(),
                    'client_business_id' => $clientBusiness->id,
                ]);
            }
        }

        if (isset($row['unit']) && !empty($row['unit'])) {
            $unit = InventoryUnitService::build()->firstOrCreate(['name' => $row['unit']]);
        }

        $type = strtolower($row['type_item']);



       $row_category = $row['category'];
        $parent = null;

       if(!is_null($row_category)){
           $categoryLevels = [];
           $level = 1;

           while (isset($row["sub_category_$level"]) && !empty($row["sub_category_$level"])) {
               $categoryLevels[] = trim($row["sub_category_$level"]);
               $level++;
           }
           $parent = InventoryCategoryService::build()->firstOrCreate($row_category, $type);

           foreach ($categoryLevels as $categoryName) {
               $parent = InventoryCategoryService::build()->firstOrCreate($categoryName, $type, $parent);
           }
       }

       $inventory = InventoryService::query()->create([
           'name' => $row['name'],
           'item_type' => 'inventory',
           'serialized' => (bool)$row['serialized'],
           'warranty' => $row['warranty'],
           'inventory_unit_id' => $unit?->id,
           'condition' => $row['condition'],
           'taxable' => (bool)$row['taxable'],
           'tax_id' => $tax?->id,
           'discounts_allowed' => (bool)$row['discounts_allowed'],
           'type' => $type,
           'inventory_category_id' => $parent?->id,
           'brand_id' => $brand?->id,
           'vendor_id' => $vendor?->id,
           'inventory_type' => !is_null($row['inventory_type']) ? strtolower($row['inventory_type']) : null
       ]);

        $inventory_item = $inventory->inventory_item()->create([
            'cost' => (float)($row['cost_default'] ?? 0),
            'avg_cost' => (float)($row['cost_default'] ?? 0),
            'upc' => $row['upc'],
            'ean' => $row['ean'],
            'sku' => $row['sku'],
            'manufacturer_sku' => $row['m_sku']
        ]);

        $business_branches = BusinessBranchService::build()->getCurrentBusinessBranches();
        foreach ($business_branches as $key => $business_branch){

            if (isset($row['location'.($key+1).'_reorder_point']) && isset($row['location'.($key+1).'_inventory_level']) && isset($row['location'.($key+1).'_inventory_in_stock']) ) {
                $branch_reorder_point =  $row['location'.($key+1).'_reorder_point'] ?? 0;
                $branch_inventory_level =  $row['location'.($key+1).'_inventory_level'] ?? 0;
                $branch_inventory_in_stock =  $row['location'.($key+1).'_inventory_in_stock'] ?? 0;
                $status = $branch_inventory_in_stock == 0 ? InventoryStatusEnum::OUT_OF_STOCK->value : ( $branch_inventory_in_stock >= $branch_reorder_point ? InventoryStatusEnum::IN_STOCK->value : InventoryStatusEnum::LOW_STOCK->value);

                if((bool)$row['serialized']){
                    InventorySerialNumberService::build()->storeSerialsForImport($inventory_item, $branch_inventory_in_stock, $business_branch);
                }
                // Proceed with further processing
            } else {
                $branch_reorder_point =  0;
                $branch_inventory_level =  0;
                $branch_inventory_in_stock = 0;
                $status =  InventoryStatusEnum::OUT_OF_STOCK->value;
            }

            $branchInventory = $inventory_item->branch_inventory()->create([
                'point' => (int)$branch_reorder_point,
                'level' => (int)$branch_inventory_level,
                'in_stock_quantity' => (int)$branch_inventory_in_stock,
                'status' => $status,
                'business_branch_id' => $business_branch->id
            ]);

            $pricingGroup = PricingGroupService::query()->where('default', true)->first();

            $markup = $pricingGroup->amount;
            $cost = (float)($row['cost_default'] ?? 0);
            $price = $cost * (1 + ($markup / 100));
            $margin = $price > 0 ? (($price - $cost) / $price) * 100 : 0;

            $branchInventory->pricing_groups()->attach($pricingGroup->id, [
                'price' => $price,
                'inclusive_price' => 0,
                'markup' => $markup,
                'margin' => $margin,
            ]);
        }

        return $inventory;
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->failures[] = $failure;
        }
    }

    public function onError(\Throwable $e)
    {
        $this->errors[] = $e->getMessage();
    }

    public function getFailures()
    {
        return $this->failures;
    }

    public function getErrors()
    {
        return $this->errors;
    }

    public function chunkSize(): int
    {
        return 100;
    }
}
