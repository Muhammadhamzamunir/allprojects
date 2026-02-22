<?php

namespace App\Http\Requests\Api\Expense;

use Illuminate\Foundation\Http\FormRequest;

class UpdateExpenseRequest extends FormRequest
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
            'date' => 'nullable|date',
            'note' => 'nullable|string',
            'total' => 'required|numeric|min:0',
            'items' => 'nullable|json',
            'client' => 'required',
            'reference_no' => 'nullable|string',
            'payment_method' => 'nullable|string',
        ];
    }
}
