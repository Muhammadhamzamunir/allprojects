<?php

namespace App\Http\Requests\Api\PricingGroup;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePricingGroupRequest extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'active' => 'sometimes|boolean',
            'type' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'default' => 'boolean',
        ];
    }

}
