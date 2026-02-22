<?php

namespace App\Http\Requests\Api\OrderType;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderTypeRequest extends FormRequest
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
            'name' => 'required|string|unique:order_types,name|max:255',
        ];
    }
}
