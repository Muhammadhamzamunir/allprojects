<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class TaxResource extends JsonResource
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
            'active' => $this->active === 1,
            'default' => $this->default === 1,
            'type' => $this->type,
            'amount' => $this->amount,
            'short_name' => $this->short_name,
            'code' => $this->code,
            'tax_class' => TaxClassResource::collection($this->tax_class),
            'branch' => $this->business_branch,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
