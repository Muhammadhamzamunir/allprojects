<?php

namespace App\Http\Requests\Api\Refurbish;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRefurbishRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => 'required|exists:refurbishes,id',
            'name' => 'nullable|string|max:255',
            'cost' => 'required|numeric|min:0',
            'inventory_cost' => 'required|numeric|min:0',
            'quote_item_id' => 'exists:quote_items,id',
        ];
    }
}
