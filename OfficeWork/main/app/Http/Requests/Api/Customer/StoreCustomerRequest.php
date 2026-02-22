<?php

namespace App\Http\Requests\Api\Customer;

use App\Models\Admin\Customer;
use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
//        return auth()->user()->can('create', Customer::class);
    }

    /**
     * @return array[]
     */
    public function rules(): array
    {
        return [
            'type' => 'required|string|in:individual,business',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'store_credits' => 'boolean',
            'business_name' => 'nullable|string|max:255',
            'email' => 'nullable|email:rfc,dns|indisposable|unique:customers,email',
            'phone' => 'nullable|regex:/^([0-9\s\-\+\(\)]*)$/|unique:customers,phone',
            'secondary_phone' => 'nullable|regex:/^([0-9\s\-\+\(\)]*)$/|unique:customers,secondary_phone|different:phone',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'post_code' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'employee.id' => 'nullable|exists:users,id',

        ];
    }
}
