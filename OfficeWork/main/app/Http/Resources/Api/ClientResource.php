<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class ClientResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        match ($this->type){
            'supplier' => $clientable = VendorResource::make($this->clientable),
            'customer' => $clientable = CustomerResource::make($this->clientable),
            'employee' => $clientable = $this->clientable,
            default => $clientable = null,
        };

        return [
            'id' => $this->id,
            'type' => $this->type,
            'leads' => $this->leads->load('status.status_group'),
            'business' => $this->business,
            'clientable' => $clientable,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
