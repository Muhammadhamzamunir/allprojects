<?php

namespace App\Http\Requests\Api\BusinessSettings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessSettingsRequest extends FormRequest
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
            'time_format' => 'required|string',
            'time_zone' => 'nullable|string',
            'date_format' => 'required|string',
            'language' => 'required|string',
            'currency' => 'required|string',
            'price_format' => 'required',
            'price_rounding' => 'required',
            'tax_in_price' => 'required|in:inclusive,exclusive',
            'costing_method' => 'required|in:average,fifo,lifo',
            "receipt_note" => 'nullable|string',
            "repair_only_mode" => 'required|boolean',
            'deposit_type' => 'nullable|string|in:%,$',
            'deposit_amount' => 'nullable|numeric|min:0',
            'product_serial_number_template' => ['nullable', 'string', 'max:16', 'regex:/^[A-Z0-9\-_\/,.\s\{\}:]+$/i'],
            'asset_serial_number_template' => ['nullable', 'string', 'max:16', 'regex:/^[A-Z0-9\-_\/,.\s\{\}:]+$/i'],
            'hours_of_operation' => 'nullable|array',
            'hours_of_operation.*.day' => 'required|string',
            'hours_of_operation.*.isOpen' => 'required|boolean',
            'hours_of_operation.*.startTime' => 'nullable|string',
            'hours_of_operation.*.endTime' => 'nullable|string',
            'branch' => 'required|uuid|exists:business_branches,id',
            'work_order_completion_status_id' => 'nullable|exists:statuses,id',
            'work_order_completion_actions' => 'nullable|array',
            'work_order_completion_actions.set_warranty_expiry' => 'nullable|boolean',
            'work_order_completion_actions.mark_items_sold' => 'nullable|boolean',
            'work_order_completion_actions.deduct_inventory' => 'nullable|boolean',
            'work_order_completion_actions.pay_exceptional_commissions' => 'nullable|boolean',
            'work_order_completion_actions.calculate_commission' => 'nullable|boolean',
            'work_order_completion_actions.clear_location' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'product_serial_number_template.max' => 'Product serial number template must be under 16 characters for barcode printing.',
            'product_serial_number_template.regex' => 'Product serial number template contains invalid characters. Only A-Z, 0-9, dashes, underscores, slashes, commas, dots, and placeholders are allowed.',
            'asset_serial_number_template.max' => 'Asset serial number template must be under 16 characters for barcode printing.',
            'asset_serial_number_template.regex' => 'Asset serial number template contains invalid characters. Only A-Z, 0-9, dashes, underscores, slashes, commas, dots, and placeholders are allowed.',
        ];
    }
}
