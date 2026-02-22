<?php

namespace App\Http\Requests\Api\Checklists;

use Illuminate\Foundation\Http\FormRequest;

class StoreChecklistRequest extends FormRequest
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
            'type' => 'required|string',
            'groups' => 'required|array',
            'groups.*.name' => 'nullable|string',
            'groups.*.groups' => 'sometimes|array',
            'groups.*.groups.*.name' => 'nullable|string',
            'groups.*.groups.*.is_type_of' => 'required|in:group,item',
            'groups.*.groups.*.items' => 'sometimes|array',
            'groups.*.groups.*.items.*.id' => 'required|integer',
            'groups.*.groups.*.items.*.item_name' => 'nullable|string',
            'groups.*.groups.*.items.*.is_type_of' => 'required|in:item',
            'branch' => 'required|uuid',
        ];
    }
}
