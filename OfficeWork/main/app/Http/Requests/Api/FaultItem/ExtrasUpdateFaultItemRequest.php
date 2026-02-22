<?php

namespace App\Http\Requests\Api\FaultItem;

use Illuminate\Foundation\Http\FormRequest;

class ExtrasUpdateFaultItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'status_id' => 'sometimes|nullable|exists:statuses,id',
            'checklist' => 'sometimes|nullable|array',
            'schedule_date' => 'sometimes|nullable|date',
            'duration' => 'sometimes|nullable|string',
            'employee_id' => 'sometimes|nullable|exists:users,id',
            'dynamic_attributes' => 'sometimes|nullable|array',
            'tasks' => 'sometimes|nullable|array',
            'note' => 'sometimes|nullable|string',
            'other_breadcrumbs' => 'sometimes|nullable|array',
        ];
    }
}
