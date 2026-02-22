<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class TransactionRegisterResource extends JsonResource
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
            'name' => $this->name,
            'status' => $this->status,
            'business_branch' => BusinessBranchResource::make($this->businessBranch),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
