<?php

namespace App\Http\Requests\Api\Quote;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuoteRequest extends FormRequest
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
            'id'             => ['sometimes', 'nullable', 'exists:quotes,id'],
            'fault_item_id'  => ['nullable', 'exists:fault_items,id'],

            'discount'       => ['nullable', 'numeric', 'min:0'],
            'subtotal'       => ['required', 'numeric', 'min:0'],
            'tax'            => ['required', 'numeric', 'min:0'],
            'total'          => ['required', 'numeric', 'min:0'],
            'total_amount'   => ['required', 'numeric', 'min:0'],
            'profit'         => ['nullable', 'numeric'],

            'items'          => ['required', 'nullable'],
        ];
    }
}
