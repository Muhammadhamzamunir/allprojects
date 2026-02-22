<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeScheduleResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'is_working_day' => $this->is_working_day,
            'leave_type' => $this->leave_type,
            'reason' => $this->reason,
            'date' => $this->date,
            'total_hours' => $this->total_hours,
            'employee' => UserResource::make($this->employee),
            'shifts' => EmployeeScheduleShiftResource::collection($this->scheduleShifts),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
