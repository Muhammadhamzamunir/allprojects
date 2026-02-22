<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'income' => $this->income,
            'expense' => $this->expense,
            'balance' => $this->balance,
            'total' => $this->total,
            'metadata' => json_decode($this->metadata),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
