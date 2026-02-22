<?php

namespace App\Http\Requests\Api\PaymentMethod;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentMethodRequest extends FormRequest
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
            'name'              => 'sometimes|required|string|max:255',
            'active'            => 'sometimes|boolean',
            'short_name'        => 'nullable|string|max:255',
            'code'              => 'nullable|string|max:255',
        ];
    }
}
