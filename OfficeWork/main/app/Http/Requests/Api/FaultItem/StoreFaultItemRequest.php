<?php

namespace App\Http\Requests\Api\FaultItem;

use Illuminate\Foundation\Http\FormRequest;

class StoreFaultItemRequest extends FormRequest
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
            'add_to_asset' => 'nullable|boolean',
            'serial_number' => 'nullable|string',
            'dynamic_attributes' => 'nullable|array',
            'registry_id' => 'nullable|exists:registries,id',
            'client_id' => 'nullable|exists:clients,id',
            'work_order_id' => 'nullable|exists:work_orders,id',
            'other_breadcrumbs' => 'nullable|array',
        ];
    }
}
