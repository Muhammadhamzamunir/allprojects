<?php

namespace App\Http\Requests\Api\WorkOrderTimer;

use Illuminate\Foundation\Http\FormRequest;

class UpdateWorkOrderTimerRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'start_time' => 'nullable|date_format:Y-m-d\TH:i:s.v\Z',
            'end_time' => 'nullable|date_format:Y-m-d\TH:i:s.v\Z|after_or_equal:start_time',
        ];
    }
}
