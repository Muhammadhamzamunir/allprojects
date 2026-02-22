<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class BusinessSettingsResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            "time_format" => $this->time_format,
            "time_zone" => $this->time_zone,
            "date_format" => $this->date_format,
            "language" => $this->language,
            "currency" => $this->currency,
            "price_format" => $this->price_format,
            "price_rounding" => $this->price_rounding,
            "tax_in_price" => $this->tax_in_price,
            "costing_method" => $this->costing_method,
            "deposit_type" => $this->deposit_type,
            "deposit_amount" => $this->deposit_amount,
            "receipt_note" => $this->receipt_note,
            "repair_only_mode" => $this->repair_only_mode,
            "product_serial_number_template" => $this->product_serial_number_template,
            "asset_serial_number_template" => $this->asset_serial_number_template,
            "hours_of_operation" => $this->hours_of_operation,
            "work_order_completion_status_id" => $this->work_order_completion_status_id,
            "work_order_completion_actions" => $this->work_order_completion_actions,
            "work_order_completion_status" => $this->workOrderCompletionStatus,
            'business'=> $this->business,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
