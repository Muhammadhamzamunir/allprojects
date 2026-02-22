<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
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
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'name_prefix' => $this->name_prefix,
            'store_credits' => $this->store_credits,
            'email' => $this->email,
            'phone' => $this->phone,
            'secondary_phone' => $this->secondary_phone,
            'receive_texts' => $this->receive_texts,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country' => $this->country,
            'post_code' => $this->post_code,
            'password' => $this->password,
            'note' => $this->note,
            'balance' => $this->balance,
            'balances' => BalanceResource::collection($this->balances),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
