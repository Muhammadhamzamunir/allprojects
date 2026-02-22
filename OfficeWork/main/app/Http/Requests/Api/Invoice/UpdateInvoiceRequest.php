<?php

namespace App\Http\Requests\Api\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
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
            'invoice_amount' => 'sometimes|required|numeric|min:0',
            'payment_link' => 'sometimes|nullable',
            'status_id' => 'sometimes|required|exists:statuses,id',
            'work_order_id' => 'sometimes|nullable|uuid|exists:work_orders,id',
            'sale_id' => 'sometimes|nullable|uuid|exists:sales,id',
        ];
    }
}
