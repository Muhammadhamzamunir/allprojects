<?php

namespace App\Http\Requests\Api\Lead;

use App\Models\Admin\Customer;
use App\Models\Admin\Vendor;
use App\Models\Api\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
//        return auth()->user()->can('create', Lead::class);
    }

    /**
     * @return array[]
     */
    public function rules(): array
    {
        return [
            'source' => 'nullable|string|in:phone,email,social media,lead,other,website,carry-in,referral',
            'lead_comment' => 'nullable',
            'note' => 'nullable',
            'booking_type' => 'nullable|string|max:255',
            'location' => 'nullable',
            'duration' => 'nullable',
            'item_or_service' => 'nullable',
            'schedule_date' => 'nullable',
            'employee.id' => 'nullable|exists:users,id',
            'status.id' => 'nullable|exists:statuses,id',
            'client.id' => 'nullable|max:255',
            'client.business.id' => 'nullable|max:255',
            'client.business.name' => 'nullable|string|max:255',
            'client.type' => 'required|string|in:customer,supplier',
            'client.clientable.id' => 'nullable|string|max:255',
            'client.clientable.type' => 'required|string|in:individual,business',
            'client.clientable.first_name' => 'required|string|max:255',
            'client.clientable.last_name' => 'nullable|string|max:255',
            'client.clientable.store_credits' => 'boolean',
            'client.clientable.business_name' => 'nullable|string|max:255',
            'client.clientable.email' => [
                'nullable',
                'email:rfc,dns',
                'indisposable',
                function ($attribute, $value, $fail) {
                    if(!request()->input('client.id')){
                        if (request()->input('client.type') === 'customer') {
                            if (Customer::where('email', $value)->exists()) {
                                $fail('The email has already been taken in customers.');
                            }
                        } else {
                            if (Vendor::where('email', $value)->exists()) {
                                $fail('The email has already been taken in vendors.');
                            }
                        }
                    }

                }
            ],
            'client.clientable.phone' => [
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                function ($attribute, $value, $fail) {
                    if(!request()->input('client.id')){
                        if (request()->input('client.type') === 'customer') {
                            if (Customer::where('phone', $value)->exists()) {
                                $fail('The phone has already been taken in customers.');
                            }
                        } else {
                            if (Vendor::where('phone', $value)->exists()) {
                                $fail('The phone has already been taken in vendors.');
                            }
                        }
                    }
                }
            ],
            'client.clientable.secondary_phone' => [
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                function ($attribute, $value, $fail) {
                    if(!request()->input('client.id')){
                        if (request()->input('client.type') === 'customer') {
                            if (Customer::where('secondary_phone', $value)->exists()) {
                                $fail('The secondary_phone has already been taken in customers.');
                            }
                        } else {
                            if (Vendor::where('secondary_phone', $value)->exists()) {
                                $fail('The secondary_phone has already been taken in vendors.');
                            }
                        }
                    }
                }
            ],
            'client.clientable.address' => 'nullable|string|max:255',
            'client.clientable.city' => 'nullable|string|max:255',
            'client.clientable.state' => 'nullable|string|max:255',
            'client.clientable.country' => 'nullable|string|max:255',
            'client.clientable.post_code' => 'nullable|string|max:255',
        ];
    }
}
