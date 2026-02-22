<?php

namespace App\Http\Requests\Api\Inventory;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'id' => 'nullable|uuid',
            'name' => 'required|string|max:255|unique:inventories,name',
            'warranty' => 'required',
            'image' => 'nullable',
            'duration' => 'nullable',
            'serialized' => 'required|boolean',
            'taxable' => 'required|boolean',
            'condition' => 'nullable|string',
            'tax_class.id' => 'nullable|integer|exists:tax_classes,id',
            'discount.id' => 'nullable|exists:discounts,id',
            'inventory_unit.id' => 'nullable|integer|exists:inventory_units,id',
            'discounts_allowed' => 'required|boolean',
            'type' => 'required|string|in:product,bundle,assembly,service',
            'inventory_category_id' => 'nullable|exists:inventory_categories,id',
            'brand.id' => 'nullable|uuid|exists:brands,id',
            'vendor.id' => 'nullable|uuid|exists:vendors,id',
            'matrix_attributes' => 'nullable|array',
            'matrix_attributes.*.name' => 'required|string',
            'matrix_attributes.*.value' => 'required|array|min:1',
            'inventory_type' => 'required|string|in:single,matrix',
            'inventory_item.*.upc' => 'nullable|string|max:255|unique:inventory_items,upc',
            'inventory_item.*.ean' => 'nullable|string|max:255|unique:inventory_items,ean',
            'inventory_item.*.image' => 'nullable',
            'inventory_item.*.sku' => 'nullable|string|max:255|unique:inventory_items,sku',
            'inventory_item.*.manufacturer_sku' => 'nullable|string|max:255',
            'inventory_item.*.cost' => 'required|numeric|min:0',
            'inventory_item.*.avg_cost' => 'required|numeric|min:0',
            'inventory_item.*.attributes' => 'nullable',
            'inventory_item.*.branch_inventory' => 'required',
            'inventory_item.*.serial_numbers' => 'nullable|array',
            'branch' => 'required|uuid|exists:business_branches,id',
        ];
    }
}
