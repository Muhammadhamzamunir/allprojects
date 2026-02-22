<?php

namespace App\Http\Resources\Api\CustomerQuote;

use App\Http\Resources\Api\QuoteItemResource;
use App\Models\Admin\Quote;
use App\Models\Admin\QuoteItem;
use Illuminate\Http\Resources\Json\JsonResource;

class RefurbishResource extends JsonResource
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
            'prev_cost' => $this->prev_cost,
            'cost' => $this->cost,
            'name' => $this->name,
            'quote_item' => $this->quote_item,
            'reference' => $this->quote_item->quote->quotable?->uid ?? null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
