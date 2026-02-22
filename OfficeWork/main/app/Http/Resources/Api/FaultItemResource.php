<?php

namespace App\Http\Resources\Api;

use App\Http\Services\Api\WorkOrderService;
use Illuminate\Http\Resources\Json\JsonResource;

class FaultItemResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'status' => StatusResource::make($this->status),
            'dynamic_attributes' => $this->dynamic_attributes,
            'serial_number' => $this->serial_number,
            'registry_breadcrumbs' => $this->registry_breadcrumbs,
            'registry_id' => $this->registry_id,
            'client_id' => $this->client_id,
            'client' => $this->whenLoaded('client'),
            'work_orders' => $this->whenLoaded('workOrders'),
            'schedule_date' => $this?->schedule_date,
            'duration' => $this?->duration,
            'employee_id' => $this?->employee_id,
            'asset' => $this?->asset,
            'add_to_asset' => $this?->asset_id ? true : false,
            'fault_items' => $this->whenLoaded('sameSerialFaultItems', function () {
                return $this->sameSerialFaultItems
                    ->map(function ($faultItem) {
                    $workOrder = $faultItem->workOrder;

                    return [
                        'id' => $faultItem->id,
                        'status' => StatusResource::make($faultItem->status),
                        'work_order' => $workOrder ? [
                            'id' => $workOrder->id,
                            'uid' => $workOrder->uid,
                            'type' => $workOrder->type,
                            'summary' => WorkOrderService::orderSummary($workOrder),
                        ] : null,
                        'created_at' => $faultItem->created_at,
                        'updated_at' => $faultItem->updated_at,
                    ];
                });
            }),
            'location' => $this->location_catalog,
            'checklist' => $this->checklist,
            'note' => $this->note,
            'tasks' => $this->tasks,
            'timer' => [
                'timer' => $this->timer,
                'timer_history' => $this->faultItemTimers->load('user'),
                'timer_status' => $this->timer_status,
            ],
            'leave_time' => $this->leave_time,
            'quote' => QuoteResource::make($this->quote),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
