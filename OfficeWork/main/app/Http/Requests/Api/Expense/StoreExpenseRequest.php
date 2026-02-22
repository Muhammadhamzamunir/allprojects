<?php

namespace App\Http\Requests\Api\Expense;

use Illuminate\Foundation\Http\FormRequest;

class StoreExpenseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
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
            'date' => 'nullable|date',
            'note' => 'nullable|string',
            'total' => 'required|numeric|min:0',
            'items' => 'nullable|json',
            'reference_id' => 'nullable|string',
            'reference_no' => 'nullable|string',
            'reference_type' => 'nullable|string',
            'payment_method' => 'nullable|string',
            'payrolls' => 'nullable|array',
            'client' => 'required',
        ];
    }
}
