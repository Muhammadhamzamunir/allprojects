<?php

namespace App\Http\Requests\Api\Event;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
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

            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'start_time' => 'nullable|array',
            'start_time.hours' => 'nullable|integer|min:0|max:23',
            'start_time.minutes' => 'nullable|integer|min:0|max:59',
            'start_time.seconds' => 'nullable|integer|min:0|max:59',
            'end_time' => 'nullable|array',
            'end_time.hours' => 'nullable|integer|min:0|max:23',
            'end_time.minutes' => 'nullable|integer|min:0|max:59',
            'end_time.seconds' => 'nullable|integer|min:0|max:59',
            'till_date' => 'nullable|date|after_or_equal:date',
        ];
    }
}
