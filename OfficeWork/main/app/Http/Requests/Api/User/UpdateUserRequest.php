<?php

namespace App\Http\Requests\Api\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
            'id' => 'required|exists:users,id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string',
            'email' => 'nullable|email:rfc,dns|indisposable|unique:users,email,'. $this->user->id,
            'phone' => 'nullable|min:0|unique:users,phone,'. $this->user->id,
            'role' => 'required|exists:roles,name',
            'joining_date' => 'nullable',
        ];
    }
}
