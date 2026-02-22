<?php

namespace App\Http\Requests\Api\WorkOrder;

use Illuminate\Foundation\Http\FormRequest;

class StoreWorkOrderRequest extends FormRequest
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
            'priority' => 'nullable|string',
            'due_date' => 'nullable|date',
            'type' => 'required|string',
            'order_type_id' => 'nullable|exists:order_types,id',
            'lead' => 'nullable',
            'fault_items' => 'nullable',
            'fault_items.*.add_to_asset' => 'nullable|boolean',
            'fault_items.*.serial_number' => 'nullable|string',
            'fault_items.*.registry_id' => 'nullable|exists:registries,id',
            'fault_items.*.status_id' => 'sometimes|nullable|exists:statuses,id',
            'fault_items.*.checklist' => 'sometimes|nullable|array',
            'fault_items.*.schedule_date' => 'sometimes|nullable|date',
            'fault_items.*.duration' => 'sometimes|nullable|string',
            'fault_items.*.employee_id' => 'sometimes|nullable|exists:users,id',
            'fault_items.*.dynamic_attributes' => 'sometimes|nullable|array',
            'fault_items.*.tasks' => 'sometimes|nullable|array',
        ];
    }
}
