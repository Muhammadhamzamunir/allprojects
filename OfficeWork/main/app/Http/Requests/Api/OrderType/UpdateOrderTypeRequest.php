<?php

namespace App\Http\Requests\Api\OrderType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderTypeRequest extends FormRequest
{
    /**
     * @return bool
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
            'name' => 'required|string'
        ];
    }
}
