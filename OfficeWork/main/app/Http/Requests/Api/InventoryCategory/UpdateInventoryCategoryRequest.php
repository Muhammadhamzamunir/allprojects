<?php

namespace App\Http\Requests\Api\InventoryCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventoryCategoryRequest extends FormRequest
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
     * @return array[]
     */
    public function rules(): array
    {
        return [
            'id' => 'nullable|integer',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('inventory_categories', 'name')->where(function ($query) {
                    $query->whereNull('parent_id');
                })
                    ->ignore(request('id'), 'id')
            ],
            'parent' => 'nullable|integer|exists:inventory_categories,id',
            'children' => 'nullable',
            'type' => 'required|string',
        ];
    }
}
