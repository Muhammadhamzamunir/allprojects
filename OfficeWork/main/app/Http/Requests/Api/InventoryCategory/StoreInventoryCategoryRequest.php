<?php

namespace App\Http\Requests\Api\InventoryCategory;

use App\Models\Admin\InventoryCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInventoryCategoryRequest extends FormRequest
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
        $rules = [
            'id' => 'nullable|integer',
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'parent' => 'nullable|integer|exists:inventory_categories,id',
            'children' => 'nullable',
            'type' => 'required|string',
        ];

        if (is_null(request('parent'))) {
            $rules['name'][] = Rule::unique('inventory_categories', 'name')
                ->whereNull('parent_id')
                ->ignore(request('id'), 'id');
        }

        return $rules;
    }

}
