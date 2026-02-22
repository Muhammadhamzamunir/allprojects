<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseResource extends JsonResource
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
            'date' => $this->date,
            'note' => $this->note,
            'total' => $this->total,
            'items' => json_decode($this->items),
            'reference_no' => $this->reference_no,
            'payment_method' => $this->payment_method,
            'client' => $this->client,
            'referenceable' => $this->referenceable,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
