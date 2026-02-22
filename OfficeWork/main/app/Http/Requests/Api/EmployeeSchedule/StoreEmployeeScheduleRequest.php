<?php

namespace App\Http\Requests\Api\EmployeeSchedule;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeScheduleRequest extends FormRequest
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
            'is_working_day' => 'required|boolean',
            'leave_type' => 'nullable|string|max:255',
            'reason' => 'nullable|string|max:1000',
            'date' => 'required|date',
            'till_date' => 'nullable|date|after_or_equal:date',
            'total_hours' => 'nullable|string|max:255',
            'employee_id' => 'required|uuid|exists:users,id',
            'shifts' => 'nullable|array|min:1',
            'shifts.*.start_time' => 'required|array',
            'shifts.*.end_time' => 'required|array',
            'shifts.*.total_hours' => 'nullable|string|max:10',
        ];
    }
}
