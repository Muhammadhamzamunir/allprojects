<?php

namespace App\Http\Requests\Api\Discount;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiscountRequest extends FormRequest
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
            'name' => 'required|string|max:255|unique:discounts,name,'.$this->discount,
            'active' => 'required|boolean',
            'type' => 'required|in:$,%',
            'amount' => 'required|numeric|min:0',
            'discount_type' => 'required|in:time based,fixed',
            'start_date' => 'nullable|date_format:Y-m-d\TH:i:s.000\Z',
            'end_date' => 'nullable|date_format:Y-m-d\TH:i:s.000\Z|after_or_equal:start_date',
            'branch' => 'required|uuid|exists:business_branches,id',
        ];
    }
}
