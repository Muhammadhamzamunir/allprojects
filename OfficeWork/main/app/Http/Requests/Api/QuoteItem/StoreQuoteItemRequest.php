<?php

namespace App\Http\Requests\Api\QuoteItem;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteItemRequest extends FormRequest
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
            'inventory_item_id' => 'sometimes|exists:inventory_items,id',
            'fault_item_id' => 'required|exists:fault_items,id',
        ];
    }
}
