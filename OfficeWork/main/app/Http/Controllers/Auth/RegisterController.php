<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin\User;
use App\Providers\RouteServiceProvider;
use App\Traits\RegisterUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new admins as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional core.
    |
    */

    use RegisterUsers;

    /**
     * Where to redirect admins after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'invitation_token' => ['required', 'size:64', 'exists:leads,invitation_token'],
            'domain' => ['required', 'string', 'max:255', 'unique:domains,domain'],
            'business_name' => ['required', 'string', 'unique:businesses,name'],
            'branch_name' => ['nullable', 'string'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => [],
            'email' => ['required', 'string', 'email:rfc,dns', 'indisposable', 'max:255', 'unique:users', 'unique:tenants'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[a-z]/',
                'regex:/[A-Z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&]/',
                'confirmed'
            ],
            'recaptchaToken' => 'nullable',
        ], [
            'password.regex' => 'Password must include at least one uppercase letter, one lowercase letter, one number, and one special character.',
        ]);
    }


    /**
     * @param array $data
     * @return mixed
     */
    protected function createUser(array $data)
    {
        return User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'joining_date' => now()->toDateString(),
            'password' => Hash::make($data['password']),
            'pin' => 2213,
        ]);
    }
}
