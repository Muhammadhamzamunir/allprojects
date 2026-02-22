<?php

namespace App\Http\Resources\Api\CustomerQuote;

use App\Http\Resources\Api\TaxClassResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerBusinessResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'branch' => $this->business_branch,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
