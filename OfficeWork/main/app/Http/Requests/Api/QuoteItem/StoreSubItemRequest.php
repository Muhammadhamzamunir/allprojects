<?php

namespace App\Http\Requests\Api\QuoteItem;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubItemRequest extends FormRequest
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
            'items.*.inventory_item_id' => 'required|exists:inventory_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.fault_item_id' => 'required|exists:fault_items,id',
            'items.*.parent_id' => 'sometimes|nullable|exists:quote_items,id',
        ];
    }
}
