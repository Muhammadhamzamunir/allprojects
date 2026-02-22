<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class BusinessResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'uid' => $this->uid,
            'name'=> $this->name,
            'email'=> $this->email,
            'phone'=> $this->phone,
            'address'=> $this->address,
            'country'=> $this->country,
            'state'=> $this->state,
            'city'=> $this->city,
            'postcode'=> $this->postcode,
            'registration_number'=> $this->registration_number,
            'application_key'=> tenant()->application_key,
            'logo'=> json_decode($this->logo),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
