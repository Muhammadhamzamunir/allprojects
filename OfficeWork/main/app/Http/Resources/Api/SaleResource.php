<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class SaleResource extends JsonResource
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
            'status' => $this->status,
            'business_branch_id' => $this->business_branch_id,
            'lead' => LeadResource::make($this->lead),
            'quote' => QuoteResource::make($this->quote),
            'payments' => $this->payments,
            'balances' => $this->references,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
