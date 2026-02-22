<?php

namespace App\Http\Resources\Api;

use App\Http\Services\Api\WorkOrderService;
use App\Models\Admin\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class StatusWorkOrderResource extends JsonResource
{

    public function toArray($request)
    {
        dd($this);
        $employee = $this->employee;
        $quote = $this->quote;
        $workOrder = $this->workOrder;
        $customer = $workOrder->lead?->client->clientable;
        $status = [
            'id' => $this->status->id,
            'name' => $this->status->name,
            'default' => $this->status->default,
            'status_group_id' => $this->status->status_group_id,
            'status_group' => $this->status->status_group,
        ];
        return [
            'id' => $this->id,
            'uid' => $workOrder->uid,
            'type' => $workOrder->type,
            'order_type' => $workOrder->orderType,
            'due_date' => $workOrder->due_date,
            'schedule_date' => $this->schedule_date,
            'priority' => $workOrder->priority,
            'status' => $status,
            'lead' => [
                'client' => [
                    'full_name' => $customer?->full_name,
                    'name_prefix' => $customer?->name_prefix,
                ]
            ],
            'quote' => [
                'need_attention' => $quote->need_attention,
                'total'=> $quote->total,
            ],
            'summary' => WorkOrderService::orderSummary($workOrder),
            'display_index'=> $workOrder->display_index,
            'employee' => is_null($employee) ? [] :[
                'id' => $employee->id,
                'full_name' => $employee->full_name,
                'name_prefix' => $employee->name_prefix,
                'image'=> $employee->image,
            ],
            'item_or_service' => FaultItemResource::make($this),
            'dynamic_attributes' => json_decode($this->dynamic_attributes),
        ];
    }
}
