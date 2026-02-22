<?php

namespace App\Http\Requests\Api\GRNs;

use Illuminate\Foundation\Http\FormRequest;

class StoreGRNRequest extends FormRequest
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
            'status' => 'required|string',
            'received_by' => 'nullable',
            'received_by.id' => 'nullable|uuid|exists:users,id',
            'received_date' => 'nullable|date',
            'purchase_order_id' => 'required|uuid|exists:purchase_orders,id',
            'note' => 'nullable|string|max:1000',
            'subtotal' => 'required|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'other' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0|gte:subtotal',
            'purchase_order_items' => 'required|array',
            'purchase_order_items.*.purchase_order_item_id' => 'required|exists:purchase_order_items,id',
            'purchase_order_items.*.received_quantity' => 'required|integer|min:0'
        ];
    }
}
