<?php

namespace App\Http\Requests\Api\Sale;

use Illuminate\Foundation\Http\FormRequest;

class StoreSaleRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'lead' => ['sometimes', 'nullable', 'array'],
            'lead.client' => ['sometimes', 'array'],
            'lead.source' => ['sometimes', 'nullable', 'string'],
            'lead.status.id' => ['sometimes', 'nullable', 'exists:statuses,id'],
            'status' => ['sometimes', 'nullable', 'string'],
            'quote' => ['required', 'array'],
            'quote.items' => ['sometimes', 'nullable', 'array'],
            'inputValues' => ['sometimes', 'nullable', 'array'],
            'inputValues.*' => ['nullable', 'numeric'],
            'till' => ['sometimes', 'nullable', 'array'],
            'till.*' => ['nullable', 'numeric'],
            'changeDue' => ['sometimes', 'nullable', 'numeric'],
            'payment' => ['sometimes', 'nullable', 'numeric'],
            'pay_later' => ['sometimes', 'nullable', 'boolean'],
            'balance' => ['sometimes', 'nullable', 'numeric'],
            'billing_type' => ['sometimes', 'nullable', 'string'],
            'estimated_profit' => ['nullable', 'numeric'],
            'cost_of_goods' => ['nullable', 'numeric'],
            'transaction_register_id' => ['sometimes', 'nullable', 'uuid', 'exists:transaction_registers,id'],
            'user' => ['sometimes', 'nullable', 'uuid', 'exists:users,id'],
        ];
    }
}

