<?php

namespace App\Http\Requests\Api\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryRequest extends FormRequest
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
        $rules = [
            'id' => 'nullable|uuid',
            'name' => 'required|string|max:255|unique:inventories,name,' . $this->inventory->id,
            'warranty' => 'nullable',
            'image' => 'nullable',
            'duration' => 'nullable',
            'serialized' => 'required|boolean',
            'taxable' => 'required|boolean',
            'condition' => 'nullable|string',
            'tax_class.id' => 'nullable|integer|exists:tax_classes,id',
            'discount.id' => 'nullable|exists:discounts,id',
            'inventory_unit.id' => 'nullable|integer|exists:inventory_units,id',
            'type' => 'required|string|in:product,bundle,assembly,service',
            'inventory_category_id' => 'nullable|exists:inventory_categories,id',
            'brand.id' => 'nullable|uuid|exists:brands,id',
            'vendor.id' => 'nullable|uuid|exists:vendors,id',
            'matrix_attributes' => 'nullable',
            'inventory_type' => 'nullable|string|in:single,matrix',
            'inventory_item' => 'required|array',
            'inventory_item.*.id' => 'nullable|integer|exists:inventory_items,id',
            'inventory_item.*.image' => 'nullable',
            'inventory_item.*.manufacturer_sku' => 'nullable|string|max:255',
            'inventory_item.*.cost' => 'required|numeric|min:0',
            'inventory_item.*.avg_cost' => 'required|numeric|min:0',
            'inventory_item.*.attributes' => 'nullable',
            'inventory_item.*.branch_inventory' => 'required',
            'inventory_item.*.serial_numbers' => 'nullable|array',
            'branch' => 'required|uuid|exists:business_branches,id',
        ];

        foreach ($this->input('inventory_item', []) as $index => $item) {
            $itemId = $item['id'] ?? null;

            $rules["inventory_item.$index.upc"] = [
                'nullable', 'string', 'max:255',
                Rule::unique('inventory_items', 'upc')->ignore($itemId),
            ];
            $rules["inventory_item.$index.ean"] = [
                'nullable', 'string', 'max:255',
                Rule::unique('inventory_items', 'ean')->ignore($itemId),
            ];
            $rules["inventory_item.$index.sku"] = [
                'nullable', 'string', 'max:255',
                Rule::unique('inventory_items', 'sku')->ignore($itemId),
            ];
        }

        return $rules;
    }
}
