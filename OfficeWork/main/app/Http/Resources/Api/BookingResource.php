<?php

namespace App\Http\Resources\Api;

use App\Models\Admin\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{

    public function toArray($request)
    {

        return [
            'id' => $this->id,
            'schedule_date' => $this->schedule_date,
            'employee' => UserResource::make($this->employee),
            'booking_type' => $this->booking_type,
            'duration' => $this->duration,
            'note' => $this->note,
            'quote' => $this->quote,
            'item_or_service' => ItemServiceResource::make($this->fault_item),
            'lead' => LeadResource::make($this->lead),
            'registry_id' => $this->registry_id,
            'registry_breadcrumbs' => $this->registry_breadcrumbs,
            'other_breadcrumbs' => $this->other_breadcrumbs,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
