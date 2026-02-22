<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'type' => $this->type,
            'delivery_status' => $this->delivery_status,
            'courier_type' => $this->courier_type,
            'is_same_as_secondary_address' => $this->is_same_as_secondary_address,
            'secondary_address' => $this->secondary_address,
            'business_branch_id'=> $this->business_branch_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
