<?php

namespace App\Http\Controllers;

use App\Jobs\SendDemoRegistrationMailJob;
use App\Mail\DemoRegisterationMail;
use App\Models\Admin\Lead;
use App\Traits\VerifyReCaptcha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class DemoController extends Controller
{
    use VerifyReCaptcha;

    /**
     * @param array $data
     * @return \Illuminate\Validation\Validator
     */
    protected function validator(array $data): \Illuminate\Validation\Validator
    {
        return Validator::make($data, [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:rfc,dns', 'indisposable', 'max:255'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'business_website' => ['nullable', 'string', 'max:255'],
            'items' => ['nullable', 'json'],
            'previous_system' => ['nullable', 'string', 'max:255'],
            'additional' => ['nullable', 'string'],
            'no_of_employees' => ['nullable', 'string', 'max:255'],
            'phone_number' => [
                'required',
                'string',
                'regex:/^\+?[1-9]\d{7,14}$/',
            ],
        ], [
            'phone_number.required' => 'Please enter your phone number.',
            'phone_number.regex' => 'Please enter a valid phone number.',
        ]);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws ValidationException
     */
    public function __invoke(Request $request): mixed
    {
        $this->validator($request->all())->validate();

        //        if($request->has('recaptchaToken') && !$this->verifyCaptcha($request)){
        //            return response()->json(['error' => 'reCAPTCHA validation failed'], 422);
        //        }

        DB::Transaction(function () use ($request, &$demo_users) {
            $demo_users = Lead::create($request->all());
            dispatch(new SendDemoRegistrationMailJob($demo_users));
        });

        return $demo_users;
    }
}
