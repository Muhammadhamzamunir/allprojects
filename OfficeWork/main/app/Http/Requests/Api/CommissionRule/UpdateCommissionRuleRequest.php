<?php

namespace App\Http\Requests\Api\CommissionRule;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCommissionRuleRequest extends FormRequest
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
            'metadata' => 'nullable',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|string|max:255|in:$,%',
            'commission_type' => 'nullable|string|max:255',
            'cancel_when_deleted' => 'required|boolean',
            'description' => 'nullable|string',
        ];
    }
}
