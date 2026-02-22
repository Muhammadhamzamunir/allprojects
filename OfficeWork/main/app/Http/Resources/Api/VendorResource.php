<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class VendorResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'client' => $this->client,
            'secondary_phone' => $this->secondary_phone,
            'website' => $this->website,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'name_prefix' => $this->name_prefix,
            'phone' => $this->phone,
            'business'=> $this->client?->business,
            'email' => $this->email,
            'address' => $this->address,
            'account_no' => $this->account_no,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'post_code' => $this->post_code,
            'note' => $this->note,
            'balance' => $this->balance,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
