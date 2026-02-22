<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemServiceResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'asset' => AssetResource::make($this->asset),
            'service' => $this->service,
            'directories' => json_decode($this->directories) ?? [],
            'location' => $this->location_catalog,
            'serial_number' => $this->serial_number,
            'issues' => $this->issues ?? [],
            'accessories' => $this->accessories ?? [],
            'taskType' => $this->task_type,
            'pre_payment_amount' => $this->pre_payment_amount,
            'is_pre_payment_paid' => $this->is_pre_payment_paid,
            'work_orders' => $this->work_orders->load('status', 'status.status_group', 'quote.quoteItems'),
            'attributes' => $this->attributes,
            'dynamic_attributes' => json_decode($this->dynamic_attributes),
            'note' => $this->note,
            'add_to_asset' => !is_null($this->asset),
            'business_branch_id'=> $this->business_branch_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
