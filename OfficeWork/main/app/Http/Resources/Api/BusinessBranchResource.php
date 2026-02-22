<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class BusinessBranchResource extends JsonResource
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
            'branch_name' => $this->branch_name,
            'main' => $this->main,
            'branch_email' => $this->branch_email,
            'branch_phone' => $this->branch_phone,
            'address' => $this->address,
            'country' => $this->country,
            'state' => $this->state,
            'city' => $this->city,
            'postcode' => $this->postcode,
            'business' => $this->business,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
