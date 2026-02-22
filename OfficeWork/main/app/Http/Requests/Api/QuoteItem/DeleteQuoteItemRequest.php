<?php

namespace App\Http\Requests\Api\QuoteItem;

use Illuminate\Foundation\Http\FormRequest;

class DeleteQuoteItemRequest extends FormRequest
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
            'id' => 'required|exists:quote_items,id',
            'quantity' => 'required|numeric',
            'note' => 'nullable|string',
            'reason' => 'nullable|string',
            'serials' => 'nullable|array',
            'type' => 'nullable|string',
        ];
    }
}
