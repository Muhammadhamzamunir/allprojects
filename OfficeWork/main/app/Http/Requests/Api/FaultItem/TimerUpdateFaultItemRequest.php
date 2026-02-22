<?php

namespace App\Http\Requests\Api\FaultItem;

use Illuminate\Foundation\Http\FormRequest;

class TimerUpdateFaultItemRequest extends FormRequest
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
            'action' => 'required|in:start,stop',
        ];
    }
}
