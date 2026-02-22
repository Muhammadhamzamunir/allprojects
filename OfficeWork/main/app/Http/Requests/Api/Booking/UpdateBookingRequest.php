<?php

namespace App\Http\Requests\Api\Booking;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingRequest extends FormRequest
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
            'booking_type' => 'required|string|max:255',
            'employee' => 'nullable',
            'employee.id' => 'sometimes|nullable|exists:users,id',
            'schedule_date' => 'required|nullable|date',
            'duration' => 'nullable|max:255',
            'note' => 'nullable|string',
            'lead' => 'required',
            'lead.id' => 'required|exists:leads,id',
            'lead.status.id' => 'required|exists:statuses,id',
            'quote' => 'nullable',
        ];
    }
}
