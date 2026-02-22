<?php

namespace App\Http\Requests\Api\Payment;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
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
            'billing_type'      => 'required|string|max:255',
            'payment'            => 'required|numeric',
            'total_amount'            => 'required|numeric',
            'changeDue'            => 'required|numeric',
            'deposit_amount'            => 'nullable|numeric',
            'inputValues' => 'sometimes|nullable|array',
            'till' => 'sometimes|nullable|array',
            'pay_later'        => 'sometimes|boolean',
            'work_order_id'     => 'nullable|uuid|exists:work_orders,id',
            'transaction_register_id' => 'nullable|uuid|exists:transaction_registers,id',
        ];
    }
}
