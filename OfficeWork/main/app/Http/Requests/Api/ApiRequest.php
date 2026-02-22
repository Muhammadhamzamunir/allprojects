<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

abstract class ApiRequest extends FormRequest
{
    /**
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
            'Authorization' => [
                'required',
                'string',
                'starts_with:Bearer ',
            ],
            'X-BRANCH' => [
                'required',
                'regex:/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            ],
        ];
    }

    /**
     * @return string[]
     */
    public function attributes(): array
    {
        return [
            'Authorization' => 'Authorization header',
            'X-BRANCH' => 'X-BRANCH header',
        ];
    }


    /**
     * @param Validator $validator
     * @return mixed
     */
    protected function failedValidation(Validator $validator): mixed
    {
        throw new HttpResponseException(response()->json([
            'errors' => $validator->errors(),
        ], 422));
    }


    /**
     * @return void
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'Authorization' => $this->header('Authorization'),
            'X-BRANCH' => $this->header('X-BRANCH'),
        ]);
    }
}
