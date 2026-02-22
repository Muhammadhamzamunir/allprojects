<?php

namespace App\Http\Requests\Api\QuoteItem;

use Illuminate\Foundation\Http\FormRequest;

class StoreMiscelleneousItemRequest extends FormRequest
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
            'id' => 'sometimes|nullable|exists:quote_items,id',
            'add_to_inventory' => 'sometimes|boolean',
            'name' => 'nullable|string',
            'category' => 'nullable|string',
            'type' => 'nullable|string|in:service,product',
            'condition' => 'nullable|string',
            'sku' => 'nullable|string',
            'quantity' => 'nullable|numeric',
            'cost' => 'nullable|numeric',
            'price' => 'nullable|numeric',
            'cost_as_adjustment' => 'nullable|boolean',
            'refurbish' => 'sometimes|nullable',
            'fault_item_id' => 'required|exists:fault_items,id',
        ];
    }
}
