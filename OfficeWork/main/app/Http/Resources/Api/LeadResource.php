<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class LeadResource extends JsonResource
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
            'source' => $this->source,
            'lead_comment' => $this->lead_comment,
            'status'=> StatusResource::make($this->status),
            'client' => ClientResource::make($this->client),
            'employee' => UserResource::make($this->employee),
            'booking_type' => $this->booking_type,
            'location' => $this->location,
            'business' => $this->business,
            'business_branch_id'=>$this->business_branch_id,
            'schedule_date' => $this->schedule_date,
            'duration' => json_decode($this->duration),
            'note' => $this->note,
            'workOrder' => $this->workOrder,
            'item_or_service' => ItemServiceResource::make($this->fault_item),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
