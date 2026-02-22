<?php

namespace App\Http\Requests\Api\Tax;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaxRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:taxes,name,'. $this->tax->id,
            'active' => 'required|boolean',
            'default' => 'required|boolean',
            'type' => 'required|in:$,%',
            'amount' => 'required|numeric|min:0',
            'code'=> 'nullable|string|max:255',
            'short_name' => 'nullable|string|max:255',
            'tax_class' => 'array',
            'tax_class.*.name' => 'string|max:255',
            'tax_class.*.rate' => 'numeric|min:0',
            'branch' => 'required|uuid|exists:business_branches,id',
        ];
    }
}
