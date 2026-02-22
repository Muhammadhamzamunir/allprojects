<?php

namespace App\Observers\Api;

use App\Enums\WorkOrderStatusEnum;
use App\Facades\Helper;
use App\Http\Services\Api\AssetLocationService;
use App\Http\Services\Api\QuoteService;
use App\Http\Services\Api\RegistryService;
use App\Http\Services\Api\StatusService;
use App\Http\Services\Core\EventService;
use App\Models\Admin\WorkOrder;
use Illuminate\Support\Facades\Auth;

class WorkOrderObserver
{
    /**
     * Handle the WorkOrder "created" event.
     */
    public function created(WorkOrder $workOrder): void
    {
        Helper::Log($workOrder,  'log',[
            "action" => "status",
            "label" => ucwords($workOrder->status?->name),
            "color" => ucwords($workOrder->status?->status_group?->color),
            "created_by" => Auth::user(),
            "description" => 'created '. ('Estimate' === $workOrder->type ? 'estimate' : 'work order')
        ]);
    }

    /**
     * @param WorkOrder $workOrder
     * @return void
     */
    public function updated(WorkOrder $workOrder): void
    {
        if ($workOrder->wasChanged(['type'])) {
            Helper::Log($workOrder,  'log',[
                "action" => "status",
                "created_by" => Auth::user(),
                "description" => 'converted estimate to work order'
            ]);
        }

        if ($workOrder->wasChanged(['priority'])) {
            Helper::Log($workOrder, 'log', [
                "action" => "priority",
                "label" => ucwords($workOrder->priority),
                "color" => $workOrder->priority == 'urgent' ? '#f87462' : '#8590a2',
                "created_by" => Auth::user(),
                "description" => 'changed priority '
            ]);
        }

        if ($workOrder->wasChanged(['due_date'])) {
            Helper::Log($workOrder, 'log', [
                "action" => "due_date",
                "created_by" => Auth::user(),
                "description" => 'changed due date to '. formatDate($workOrder->due_date ?? '')
            ]);
        }
    }

    /**
     * Handle the WorkOrder "deleted" event.
     */
    public function deleted(WorkOrder $workOrder): void
    {
        $workOrder->status_id = request()->input('status_id');
        $workOrder->save();
    }

    /**
     * Handle the WorkOrder "restored" event.
     */
    public function restored(WorkOrder $workOrder): void
    {
        //
    }

    /**
     * Handle the WorkOrder "force deleted" event.
     */
    public function forceDeleted(WorkOrder $workOrder): void
    {
        //
    }
}
