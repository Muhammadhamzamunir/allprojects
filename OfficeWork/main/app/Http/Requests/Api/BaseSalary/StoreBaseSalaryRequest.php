<?php

namespace App\Http\Requests\Api\BaseSalary;

use Illuminate\Foundation\Http\FormRequest;

class StoreBaseSalaryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return string[]
     */
    public function rules(): array
    {
        return [
            'salary_type' => 'required|string|max:255',
            'calculation_day' => 'required|string|max:255',
            'base_salary' => 'required|numeric|min:0',
            'allowed_overtime' => 'required|boolean',
            'overtime_hourly_rate' => 'required_if:allowed_overtime,true|numeric|min:0',
            'description' => 'nullable|string',
            'employee_id' => 'nullable|exists:users,id',
        ];
    }
}
