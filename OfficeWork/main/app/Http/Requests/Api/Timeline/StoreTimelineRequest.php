<?php

namespace App\Http\Requests\Api\Timeline;

use Illuminate\Foundation\Http\FormRequest;

class StoreTimelineRequest extends FormRequest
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
            'id' => 'nullable',
            'type' => 'required|in:comment,task,attachment',
            'created_at' => 'required|date',
            'fault_item_id' => 'sometimes|nullable|exists:fault_items,id',
            'work_order_id' => 'required|exists:work_orders,id',
            'metadata.created_by' => 'required',
            'metadata.description' => 'nullable|string|max:1000',
            'metadata.label' => 'nullable|string|max:255',
            'metadata.title' => 'nullable|string|max:255',
            'metadata.id' => 'nullable',
            'metadata.due_date' => 'nullable',
            'metadata.completed' => 'nullable',
            'metadata.files' => 'nullable|array|max:3',
            'metadata.files.*.content' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    $base64Data = $value;
                    if (preg_match('/^data:[\w\/.-]+;base64,/', $value)) {
                        $base64Data = preg_replace('/^data:[\w\/.-]+;base64,/', '', $value);
                    }

                    // Validate base64 decoding
                    $fileData = base64_decode($base64Data, true);
                    if ($fileData === false) {
                        $fail('The ' . $attribute . ' must be a valid base64-encoded string.');
                        return;
                    }

                    // Check file size (max 2MB = 2048KB)
                    if (strlen($fileData) > 2048 * 1024) {
                        $fail('The ' . $attribute . ' must not exceed 2048KB.');
                    }
                },
            ],
            'metadata.files.*.name' => 'nullable',
            'metadata.files.*.size' => 'nullable',
            'metadata.files.*.type' => 'nullable|string',
            'metadata.assigned' => 'nullable',
        ];
    }
}
