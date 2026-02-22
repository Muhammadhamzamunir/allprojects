<?php

namespace App\Http\Requests\Api\QuoteItem;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuoteItemRequest extends FormRequest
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
            'id' => 'required|exists:quote_items,id',
            'quantity' => 'required|numeric',
            'discount_data' => 'nullable|array',
            'tax_data' => 'nullable|array',
            'employee_id' => 'nullable|exists:users,id',
            'pricing_group_id' => 'nullable|exists:pricing_groups,id',
            'price' => 'required|numeric',
            'note' => 'nullable|string',
            'special_order' => 'sometimes|nullable',
            'serial_numbers' => 'nullable|array',
        ];
    }
}
