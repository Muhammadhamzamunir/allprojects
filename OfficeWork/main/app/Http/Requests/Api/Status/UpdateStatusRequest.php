<?php

namespace App\Http\Requests\Api\Status;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusRequest extends FormRequest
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
                Rule::unique('statuses')
                    ->where(function ($query) {
                        return $query->where('status_group_id', $this->input('status_group_id'));
                    })
                    ->ignore($this->status ? $this->status->id : null),
            ],
            'is_visible' => 'nullable|boolean',
            'status_group_id' => 'required|exists:status_groups,id',
        ];
    }

}
