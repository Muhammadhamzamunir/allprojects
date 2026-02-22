<?php

namespace App\Http\Requests\Api\Report;

use App\Http\Requests\Api\ApiRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class ProfitReportRequest extends ApiRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'type' => [
                'required',
                'json',
                function ($attribute, $value, $fail) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        return $fail('The type must be valid JSON.');
                    }
                    foreach ($decoded as $item) {
                        if (!in_array($item, ['work order', 'sale'])) {
                            return $fail('Each type must be either "work order" or "sale".');
                        }
                    }
                },
            ],
            'branches' => [
                'required',
                'json',
                function ($attribute, $value, $fail) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        return $fail('The branches must be valid JSON.');
                    }
                    foreach ($decoded as $item) {
                        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $item)) {
                            return $fail('Each branch must be a valid UUID.');
                        }
                    }
                },
            ],
            'date_range' => [
                'required',
                'json',
                function ($attribute, $value, $fail) {
                    $decoded = json_decode($value, true);
                    if (json_last_error() !== JSON_ERROR_NONE) {
                        return $fail('The date_range must be valid JSON.');
                    }
                    if (!is_array($decoded) || count($decoded) !== 2) {
                        return $fail('The date_range must be an array of exactly two dates.');
                    }
                    foreach ($decoded as $date) {
                        if (!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/', $date)) {
                            return $fail('Each date in date_range must be a valid ISO 8601 date.');
                        }
                    }
                    if (strtotime($decoded[0]) >= strtotime($decoded[1])) {
                        return $fail('The start date must be before the end date.');
                    }
                },
            ],
        ];
    }
}

