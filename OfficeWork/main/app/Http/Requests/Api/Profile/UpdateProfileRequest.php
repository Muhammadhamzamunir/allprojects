<?php

namespace App\Http\Requests\Api\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'last_name' => 'nullable|string',
            'email' => 'nullable|email:rfc,dns|indisposable|unique:users,email,'. $this->profile->id,
            'phone' => 'nullable|min:0|unique:users,phone,'. $this->profile->id,
            'role.name' => 'nullable|exists:roles,name',
            'joining_date' => 'nullable',
            'userPassword.current_password' => 'nullable|string|min:8',
            'userPassword.password' => 'nullable|string|min:8|confirmed',
            'userPassword.password_confirmation' => 'nullable|string|min:8|same:userPassword.password',
            'userPin.current_pin' => 'nullable|string',
            'userPin.pin' => 'nullable|string|min:4|confirmed',
            'userPin.pin_confirmation' => 'nullable|string|min:4|same:userPin.pin',
        ];
    }
}
