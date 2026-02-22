<?php

namespace App\Http\Requests\Api\Posting;

use Illuminate\Foundation\Http\FormRequest;

class StorePostingRequest extends FormRequest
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
            'vendor_id' => 'nullable|uuid|exists:vendors,id',
            'grn_id' => 'nullable|uuid|exists:g_r_n_s,id',
            'reference_no' => 'nullable',
            'date' => 'nullable|date',
            'note' => 'nullable|string|max:1000',
            'subtotal' => 'required|numeric|min:0',
            'shipping' => 'nullable|numeric|min:0',
            'other' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0|gte:subtotal',
            'inventory_items' => 'required|array',
            'inventory_items.*.inventory_item_id' => 'required|exists:inventory_items,id',
            'inventory_items.*.unit_cost' => 'required|numeric|min:0',
            'inventory_items.*.received_quantity' => 'required|integer|min:0'
        ];
    }
}
