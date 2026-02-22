<?php

namespace App\Http\Resources\Api;

use App\Http\Services\Api\WorkOrderService;
use App\Models\Admin\Task;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkOrdersFaultItemsResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->workOrder->id,
            'uid' => $this->workOrder->uid,
            'barcode_number' => $this->workOrder->barcode_number,
            'type' => $this->workOrder->type,
            'status' => StatusResource::make($this->status),
            'order_type' => OrderTypeResource::make($this->workOrder->orderType),
            'due_date' => $this->workOrder->due_date,
            'schedule_date' => $this->schedule_date,
            'priority' => $this->workOrder->priority,
            'duration' => $this->duration,
            'note' => $this->note,
            'timer_status' => $this->timer_status,
            'lead' => $this->workOrder->lead,
            'employee' => $this->employee,
            'item_or_service' => FaultItemResource::make($this),
            'quote' => $this->workOrder->quote?->only(['total']),
            'summary' => WorkOrderService::orderSummary($this->workOrder),
            'invoices' => InvoiceResource::collection($this->workOrder->invoices),
            'dynamic_attributes' => json_decode($this->workOrder->dynamic_attributes),
            'created_at' => $this->workOrder->created_at,
            'updated_at' => $this->workOrder->updated_at,
        ];
    }
}
