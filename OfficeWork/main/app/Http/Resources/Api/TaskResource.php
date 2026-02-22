<?php

namespace App\Http\Resources\Api;

use App\Http\Services\Api\EmployeeShiftService;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'work_order' => $this->workOrder,
            'assigned_by' => $this->assignedBy,
            'assigned_to' => $this->assignedTo,
            'due_date' => $this->due_date,
            'completed' => (bool) $this->completed,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
