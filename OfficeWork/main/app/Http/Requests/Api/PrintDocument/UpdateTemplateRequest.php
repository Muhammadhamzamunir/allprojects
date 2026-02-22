<?php

namespace App\Http\Requests\Api\PrintDocument;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                Rule::unique('print_templates')
                    ->where(fn($query) => $query->where('type', $this->input('type')))
                    ->ignore($this->id),
            ],
            'type' => 'required|string',
            'html' =>  'nullable',
            'metadata' => 'nullable',
        ];
    }
}
