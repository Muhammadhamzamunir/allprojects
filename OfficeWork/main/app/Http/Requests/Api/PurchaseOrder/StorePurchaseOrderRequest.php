<?php

namespace App\Http\Requests\Api\PurchaseOrder;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePurchaseOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array[]
     */
    public function rules(): array
    {
        return [
            'vendor_id' => 'required|exists:vendors,id',
            'reference_number' => 'nullable|string',
            'ordered_date' => 'nullable|date',
            'tracking_number' => 'nullable|string',
            'receive_date' => 'nullable|date',
            'shipping_via' => 'nullable|string',
            'shipping' => 'nullable|numeric',
            'others' => 'nullable|numeric',
            'subtotal' => 'nullable|numeric',
            'ship_to' => 'nullable|string',
            'total' => 'nullable|numeric',
            'vendor_note' => 'nullable|string',
            'items' => 'required|array',
            'items.*.id' => 'nullable|exists:inventories,id',
            'items.*.order_qty' => 'nullable|numeric|min:1',
            'items.*.unit_cost' => 'nullable|numeric',
        ];
    }
}
