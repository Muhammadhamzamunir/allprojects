<?php

namespace App\Http\Requests\Api\Vendor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVendorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array[]
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'business_name' => 'required|string|max:255',
            'website' => 'nullable|string|max:255',
            'email' => [
                'nullable',
                'email:rfc,dns',
                'indisposable',
                Rule::unique('vendors', 'email')->ignore(request('id')),
            ],
            'business_email' => [
                'nullable',
                'email:rfc,dns',
                'indisposable',
                Rule::unique('vendors', 'business_email')->ignore(request('id')),
            ],
            'business_phone' => [
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                'min:10',
                Rule::unique('vendors', 'business_phone')->ignore(request('id')),
            ],
            'phone' => [
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                'min:10',
                Rule::unique('vendors', 'phone')->ignore(request('id')),
            ],
            'secondary_phone' => [
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                'min:10',
                Rule::unique('vendors', 'secondary_phone')->ignore(request('id')),
            ],
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'post_code' => 'nullable|string|max:255',

        ];
    }
}
