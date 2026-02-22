<?php

namespace App\Http\Requests\Api\Customer;

use App\Models\Admin\Customer;
use App\Models\Api\Lead;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
//       return $this->customer && auth()->user()->can('update', $this->customer);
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
            'id' => 'nullable|exists:customers,id',
            'type' => 'required|string|in:individual,business',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'store_credits' => 'boolean',
            'business_name' => 'nullable|string|max:255',
            'email' => 'nullable|email:rfc,dns|indisposable|unique:customers,email,'. $this->customer->id,
            'phone' => 'nullable|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|unique:customers,phone,'. $this->customer->id,
            'secondary_phone' => 'nullable|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|different:phone',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'post_code' => 'nullable|string|max:255',
            'note' => 'nullable|string',

        ];
    }
}
