<?php

namespace App\Http\Requests\Api\CustomForm;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomFormRequest extends FormRequest
{
    /**
     * @return true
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
            'custom_form_name'   => 'required|string|max:255',
            'order_type_id'   => 'required|exists:order_types,id',
            'dynamic_attributes' => 'nullable|array',
            'business_branch_id' => 'nullable|uuid|exists:business_branches,id',
        ];
    }
}
