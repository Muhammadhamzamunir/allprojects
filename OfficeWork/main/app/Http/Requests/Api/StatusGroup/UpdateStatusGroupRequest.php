<?php

namespace App\Http\Requests\Api\StatusGroup;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStatusGroupRequest extends FormRequest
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
                Rule::unique('status_groups')->where(function ($query) {
                    return $query->where('groupable_type', $this->groupable_type);
                })->ignore($this->route('status_group')->id),
            ],
            'color' => 'required|string',
            'groupable_type' => 'required|string',
        ];
    }

}
