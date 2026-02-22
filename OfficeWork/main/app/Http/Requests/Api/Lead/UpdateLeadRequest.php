<?php

namespace App\Http\Requests\Api\Lead;
use App\Models\Admin\Customer;
use App\Models\Admin\Vendor;
use App\Models\Api\Lead;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
//        return auth()->user()->can('update', Lead::class);
        return true;
    }

    /**
     * @return array[]
     */
    public function rules(): array
    {
        return [
            'source' => 'sometimes|nullable|string|in:phone,email,social media,lead,other,website,carry-in,referral',
            'lead_comment' => 'sometimes|nullable|string',
            'note' => 'sometimes|nullable|string',
            'booking_type' => 'sometimes|nullable|string|max:255',
            'location' => 'sometimes|nullable|string',
            'duration' => 'sometimes|nullable|string',
            'item_or_service' => 'sometimes|nullable|string',
            'schedule_date' => 'sometimes|nullable|date',
            'employee.id' => 'sometimes|nullable|exists:users,id',
            'status.id' => 'sometimes|nullable|exists:statuses,id',
            'business_branch_id' => 'sometimes|nullable|exists:business_branches,id',
            'client.business.id' => 'nullable|max:255',
            'client.business.name' => 'nullable|string|max:255',
            'client.type' => 'required|string|in:customer,supplier',
            'client.clientable.type' => 'required|string|in:individual,business',
            'client.clientable.first_name' => 'sometimes|required|string|max:255',
            'client.clientable.last_name' => 'sometimes|nullable|string|max:255',
            'client.clientable.store_credits' => 'sometimes|boolean',
            'client.clientable.business_name' => 'sometimes|nullable|string|max:255',
             'client.clientable.id' => [
                'sometimes',
                'required',
                function ($attribute, $value, $fail) {
                    $clientType = data_get($this->input('client'), 'type');

                    if ($clientType === 'customer') {
                        if (!Customer::where('id', $value)->exists()) {
                            $fail('The selected customer does not exist.');
                        }
                    } elseif ($clientType === 'supplier') {
                        if (!Vendor::where('id', $value)->exists()) {
                            $fail('The selected supplier does not exist.');
                        }
                    } else {
                        $fail('Invalid client type provided.');
                    }
                },
            ],
            'client.clientable.email' => [
                'sometimes',
                'nullable',
                'email:rfc,dns',
                'indisposable',
                function ($attribute, $value, $fail) {
                    if (!$value) return;

                    $clientType = data_get($this->input('client'), 'type');
                    $clienteableId = data_get($this->input('client.clientable'), 'id');

                    if ($clientType === 'customer') {
                        $exists = Customer::where('email', $value)
                            ->where('id', '!=', $clienteableId)
                            ->whereHas('client', function ($query) {
                                $query->where('id', data_get($this->input('client'), 'id'));
                            })
                            ->exists();

                        if ($exists) {
                            $fail('The email has already been taken by another customer.');
                        }
                    } elseif ($clientType === 'supplier') {
                        $exists = Vendor::where('email', $value)
                            ->where('id', '!=', $clienteableId)
                            ->whereHas('client', function ($query) {
                                $query->where('id', data_get($this->input('client'), 'id'));
                            })
                            ->exists();

                        if ($exists) {
                            $fail('The email has already been taken by another supplier.');
                        }
                    }
                }
            ],
             'client.clientable.phone' => [
                'sometimes',
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                function ($attribute, $value, $fail) {
                    if (!$value) return;

                    $clientType = data_get($this->input('client'), 'type');
                    $clientId = data_get($this->input('client.clientable'), 'id');

                    if ($clientType === 'customer') {
                        $exists = Customer::where('phone', $value)
                            ->where('id', '!=', $clientId)
                            ->whereHas('client', function ($query) {
                                $query->where('id', data_get($this->input('client'), 'id'));
                            })
                            ->exists();

                        if ($exists) {
                            $fail('The phone number has already been taken by another customer.');
                        }
                    } elseif ($clientType === 'supplier') {
                        $exists = Vendor::where('phone', $value)
                            ->where('id', '!=', $clientId)
                            ->whereHas('client', function ($query) {
                                $query->where('id', data_get($this->input('client'), 'id'));
                            })
                            ->exists();

                        if ($exists) {
                            $fail('The phone number has already been taken by another supplier.');
                        }
                    }
                }
            ],
            'client.clientable.secondary_phone' => [
                'sometimes',
                'nullable',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                function ($attribute, $value, $fail) {
                    if (!$value) return;

                    $clientType = data_get($this->input('client'), 'type');
                    $clientId = data_get($this->input('client.clientable'), 'id');

                    if ($clientType === 'customer') {
                        $exists = Customer::where('secondary_phone', $value)
                            ->where('id', '!=', $clientId)
                            ->whereHas('client', function ($query) {
                                $query->where('id', data_get($this->input('client'), 'id'));
                            })
                            ->exists();

                        if ($exists) {
                            $fail('The secondary phone number has already been taken by another customer.');
                        }
                    } elseif ($clientType === 'supplier') {
                        $exists = Vendor::where('secondary_phone', $value)
                            ->where('id', '!=', $clientId)
                            ->whereHas('client', function ($query) {
                                $query->where('id', data_get($this->input('client'), 'id'));
                            })
                            ->exists();

                        if ($exists) {
                            $fail('The secondary phone number has already been taken by another supplier.');
                        }
                    }
                }
            ],
            'client.clientable.address' => 'sometimes|nullable|string|max:255',
            'client.clientable.city' => 'sometimes|nullable|string|max:255',
            'client.clientable.state' => 'sometimes|nullable|string|max:255',
            'client.clientable.country' => 'sometimes|nullable|string|max:255',
            'client.clientable.post_code' => 'sometimes|nullable|string|max:255',
        ];
    }
}
