<?php

namespace App\Http\Requests\Api\Refurbish;

use Illuminate\Foundation\Http\FormRequest;

class StoreRefurbishRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'cost' => 'required|numeric|min:0',
            'quote_item_id' => 'exists:quote_items,id',
            'inventory_item_id' => 'exists:inventory_items,id',
        ];
    }
}
