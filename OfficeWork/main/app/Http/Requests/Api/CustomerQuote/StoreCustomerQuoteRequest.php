<?php

namespace App\Http\Requests\Api\CustomerQuote;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerQuoteRequest extends FormRequest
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
            'work_order_id' => 'required|uuid|exists:work_orders,id',
            'fault_items' => 'required|array',
        ];
    }
}
