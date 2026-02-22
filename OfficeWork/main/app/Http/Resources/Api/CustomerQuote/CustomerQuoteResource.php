<?php

namespace App\Http\Resources\Api\CustomerQuote;

use App\Http\Resources\Api\QuoteResource;
use App\Http\Resources\Api\StatusResource;
use App\Http\Resources\Api\WorkOrderResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerQuoteResource extends JsonResource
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
            'status' => StatusResource::make($this->status),
            'amount' => $this->amount,
            'signature' => json_decode($this->signature),
            'quote_data' => json_decode($this->quote_data),
            'quote' => QuoteResource::make($this->quote),
            'workorder' => WorkOrderResource::make($this->workOrder),
            'business' => tenant()->business,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
