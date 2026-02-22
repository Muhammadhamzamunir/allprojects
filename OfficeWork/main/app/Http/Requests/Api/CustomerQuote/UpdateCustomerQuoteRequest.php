<?php

namespace App\Http\Requests\Api\CustomerQuote;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerQuoteRequest extends FormRequest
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
            'status' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'work_order_id' => 'required|uuid|exists:work_orders,id',
            'quote_id' => 'required|uuid|exists:quotes,id',
            'branch' => 'required|uuid|exists:business_branches,id',
        ];
    }
}
