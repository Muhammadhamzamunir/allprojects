<?php

namespace App\Http\Requests\Api\Auth;

use App\Models\Admin\User;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
{

    /**
     * @return bool
     */
    public function authorize(): bool
    {
//        return !($user == auth()->user()) || !($user instanceof User);
        return true;
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'email' => 'required|exists:users,email|email:rfc,dns|indisposable',
            'token' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ];
    }
}
