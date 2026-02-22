<?php

namespace App\Http\Resources\Api;
use Illuminate\Http\Resources\Json\JsonResource;

class EstimateResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'amount' => $this->amount,
            'status' => StatusResource::make($this->status),
            'fault_item' => $this->faultItem,
            'quote_items' => json_decode($this->quote_items),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
