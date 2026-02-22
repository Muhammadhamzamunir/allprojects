<?php

namespace App\Http\Requests\Api\Timeline;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTimelineRequest extends FormRequest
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
            'type' => 'sometimes|in:comment',
            'created_at' => 'sometimes|date',
            'workorder_id' => 'required|exists:work_orders,id',
            'metadata.created_by' => 'sometimes|uuid',
            'metadata.description' => 'sometimes|string|max:1000',
            'metadata.label' => 'sometimes|string|max:255',
            'metadata.assigned' => 'nullable|uuid',
            'metadata.due_date' => 'nullable|date',
        ];
    }
}
