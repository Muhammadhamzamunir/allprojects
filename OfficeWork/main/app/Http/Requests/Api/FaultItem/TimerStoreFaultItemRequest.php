<?php

namespace App\Http\Requests\Api\FaultItem;

use Illuminate\Foundation\Http\FormRequest;

class TimerStoreFaultItemRequest extends FormRequest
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
            'start_time' => 'required|date',
            'end_time' => 'required|date',
            'user_id' => 'required|exists:users,id',
        ];
    }
}
