<?php

namespace App\Http\Requests\Api\Client;

use App\Models\Admin\Customer;
use App\Models\Admin\Vendor;
use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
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
        $clientableId = $this->input('clientable.id'); // UUID in your payload

        return [
            'type' => 'required|string|in:customer,supplier',
            'business.id' => 'nullable|max:255',
            'business.name' => 'nullable|string|max:255',
            'clientable.type' => 'required|string|in:individual,business',
            'clientable.first_name' => 'required|string|max:255',
            'clientable.last_name' => 'nullable|string|max:255',
            'clientable.store_credits' => 'boolean',
            'clientable.email' => [
                'nullable',
                'email:rfc,dns',
                'indisposable',
                function ($attribute, $value, $fail) use ($clientableId) {
                    if (request()->type === 'customer') {
                        if (Customer::where('email', $value)
                            ->where('id', '!=', $clientableId)
                            ->whereHas('client', function ($query) {
                                $query->where('id', $this->input('id'));
                            })
                            ->exists()) {
                            $fail('The email has already been taken in customers.');
                        }
                    } else {
                        if (Vendor::where('email', $value)
                            ->whereHas('client', function ($query) {
                                $query->where('id', $this->input('id'));
                            })
                            ->where('id', '!=', $clientableId)->exists()) {
                            $fail('The email has already been taken in vendors.');
                        }
                    }
                }
            ],
            'clientable.phone' => [
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                function ($attribute, $value, $fail) use ($clientableId){
                    if (request()->type === 'customer') {
                        if (Customer::where('phone', $value)
                            ->whereHas('client', function ($query) {
                                $query->where('id', $this->input('id'));
                            })
                            ->where('id', '!=', $clientableId)
                            ->exists()) {
                            $fail('The phone has already been taken in customers.');
                        }
                    } else {
                        if (Vendor::where('phone', $value)
                            ->whereHas('client', function ($query) {
                                $query->where('id', $this->input('id'));
                            })
                            ->where('id', '!=', $clientableId)
                            ->exists()) {
                            $fail('The phone has already been taken in vendors.');
                        }
                    }
                }
            ],
            'clientable.client.secondary_phone' => [
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                function ($attribute, $value, $fail) use ($clientableId) {
                    if (request()->type === 'customer') {
                        if (Customer::where('secondary_phone', $value)
                            ->whereHas('client', function ($query) {
                                $query->where('id', $this->input('id'));
                            })
                            ->where('id', '!=', $clientableId)->exists()) {
                            $fail('The secondary_phone has already been taken in customers.');
                        }
                    } else {
                        if (Vendor::where('secondary_phone', $value)
                            ->whereHas('client', function ($query) {
                                $query->where('id', $this->input('id'));
                            })
                            ->where('id', '!=', $clientableId)->exists()) {
                            $fail('The secondary_phone has already been taken in vendors.');
                        }
                    }
                }
            ],
            'clientable.address' => 'nullable|string|max:255',
            'clientable.city' => 'nullable|string|max:255',
            'clientable.state' => 'nullable|string|max:255',
            'clientable.country' => 'nullable|string|max:255',
            'clientable.post_code' => 'nullable|string|max:255',
            'clientable.note' => 'nullable|string',
        ];
    }
}
