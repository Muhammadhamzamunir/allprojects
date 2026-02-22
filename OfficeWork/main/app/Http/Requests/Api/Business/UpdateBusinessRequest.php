<?php

namespace App\Http\Requests\Api\Business;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class UpdateBusinessRequest extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $exists = DB::connection('mysql')
                        ->table('businesses')
                        ->where('name', $value)
                        ->where('id', '!=', $this->business)
                        ->exists();

                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken.');
                    }
                },
            ],
            'email' => [
                'nullable',
                'email:rfc,dns',
                'indisposable',
                function ($attribute, $value, $fail) {
                    $exists = DB::connection('mysql')
                        ->table('businesses')
                        ->where('email', $value)
                        ->where('id', '!=', $this->business)
                        ->exists();

                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken.');
                    }
                },
            ],
            'phone' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $exists = DB::connection('mysql')
                        ->table('businesses')
                        ->where('phone', $value)
                        ->where('id', '!=', $this->business)
                        ->exists();

                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken.');
                    }
                },
            ],
            'address' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postcode' => 'nullable|string|max:255',
            'logo' => 'nullable',
            'registration_number' => [
                'nullable',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $exists = DB::connection('mysql')
                        ->table('businesses')
                        ->where('registration_number', $value)
                        ->where('id', '!=', $this->business)
                        ->exists();

                    if ($exists) {
                        $fail('The ' . $attribute . ' has already been taken.');
                    }
                },
            ],
        ];
    }
}
