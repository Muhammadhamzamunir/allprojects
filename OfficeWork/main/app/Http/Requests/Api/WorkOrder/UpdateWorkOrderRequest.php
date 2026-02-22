<?php

namespace App\Http\Requests\Api\WorkOrder;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkOrderRequest extends FormRequest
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
            'priority' => 'sometimes',
            'due_date' => 'sometimes|date',
            'order_type_id' => 'sometimes|exists:order_types,id',
            'status_id' => 'sometimes|exists:statuses,id',
            'lead' => 'nullable|array',
        ];
    }
}
