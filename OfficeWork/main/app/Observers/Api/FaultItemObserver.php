<?php

namespace App\Observers\Api;

use App\Enums\WorkOrderStatusEnum;
use App\Facades\Helper;
use App\Http\Services\Api\AssetLocationService;
use App\Http\Services\Api\QuoteService;
use App\Http\Services\Api\RegistryService;
use App\Http\Services\Api\StatusService;
use App\Http\Services\Core\EventService;
use App\Models\Admin\FaultItem;
use App\Models\Admin\WorkOrder;
use Illuminate\Support\Facades\Auth;

class FaultItemObserver
{

    /**
     * @param FaultItem $faultItem
     * @return void
     */
    public function created(FaultItem $faultItem): void
    {
        $name = $faultItem->registry_breadcrumbs->pluck('name')->join(' ');
        Helper::Log($faultItem,  'log',[
            "action" => "status",
            "label" => ucwords($faultItem->status?->name),
            "color" => ucwords($faultItem->status?->status_group?->color),
            "created_by" => Auth::user(),
            "description" => 'created '. $name .' fault item.'
        ]);
    }


    /**
     * @param FaultItem $faultItem
     * @return void
     */
    public function updated(FaultItem $faultItem): void
    {
        if ($faultItem->wasChanged(['status_id'])) {

            $status = $faultItem->status;
            Helper::Log($faultItem, 'log', [
                "action" => "status",
                "label" => ucwords($status->name),
                "color" => ucwords($status->status_group->color),
                "created_by" => Auth::user(),
                "description" => 'changed status '
            ]);
           
           
            // if($workOrder->type === 'Estimate'){
            //     $estimate = $workOrder->estimates->last();
            //     if(!is_null($estimate)){
            //         $estimate->status_id = $status->id;
            //         $estimate->save();
            //     }
            // }

            $workOrder = $faultItem->workOrder;
            $clientable = $workOrder->lead->client->clientable;

            \Illuminate\Support\Facades\Log::info("*** FaultItemObserver - Dispatching status_changed_to event ***", [
                'fault_item_id' => $faultItem->id,
                'work_order_id' => $workOrder->id,
                'status_id' => $status->id,
                'status_name' => $status->name,
                'has_quote' => !is_null($faultItem->quote),
                'quote_id' => $faultItem->quote?->id,
            ]);

            EventService::dispatch('work_order', 'status_changed_to', [
                'recipient' => $clientable->email,
                'status' => $status->name,
                'business' => business(),
                'entity' => $faultItem,
                'customer' => $clientable,
                'item' => $faultItem,
                'quote' => $faultItem->quote,
            ]);


//            if(in_array($status->name, [WorkOrderStatusEnum::CLOSED->value, WorkOrderStatusEnum::CANCELLED->value])){
//                $locationLocationId = request()->input('item_or_service.location.id');
//                if($locationLocationId){
//                    $item->update([
//                        'catalog_id' => null,
//                    ]);
//
//                    $attributes = json_decode($workOrder->dynamic_attributes, true);
//
//                    if (isset($attributes['assets']['Location'])) {
//                        $attributes['assets']['Location'] = null;
//                    }
//
//                    $workOrder->dynamic_attributes = json_encode($attributes);
//                    $workOrder->saveQuietly();
//                }
//
//                if(WorkOrderStatusEnum::CLOSED->value === $status->name){
//                    QuoteService::query()->markAsPurchased($workOrder->quote);
//                }
//
//                if(WorkOrderStatusEnum::CANCELLED->value === $status->name){
//                    QuoteService::query()->markAsCancelled($workOrder->quote);
//                }
//            }
//
//            if(WorkOrderStatusEnum::ARCHIVED->value === $status->name){
//
//                $oldStatus = StatusService::build()->find($workOrder->getOriginal('status_id'));
//
//                if(isset($oldStatus)) {
//                    if(!in_array($oldStatus->name, [WorkOrderStatusEnum::CLOSED->value, WorkOrderStatusEnum::CANCELLED->value])){
//                        QuoteService::query()->markAsCancelled($workOrder->quote);
//                        $item->update([
//                            'catalog_id' => null,
//                        ]);
//
//                        $attributes = json_decode($workOrder->dynamic_attributes, true);
//
//                        if (isset($attributes['assets']['Location'])) {
//                            $attributes['assets']['Location'] = null;
//                        }
//
//                        $workOrder->dynamic_attributes = json_encode($attributes);
//                        $workOrder->saveQuietly();
//                    }
//                }
//
//                $workOrder->withoutEvents(function () use ($workOrder) {
//                    $workOrder->delete();
//                });
//            }
        }

        if ($faultItem->wasChanged(['dynamic_attributes'])) {
            $attributes = $faultItem->dynamic_attributes;
            if (isset($attributes['asset']['Location'])) {
                $faultItem->catalog_id = data_get($attributes, 'asset.Location.0');
                $faultItem->saveQuietly();

                // foreach ( $faultItem->asset->fault_items as $item ) {
                //     $item->catalog_id = data_get($attributes, 'asset.Location.0');
                //     $item->saveQuietly();
                // }
            }
        }
        if($faultItem->wasChanged(['catalog_id'])){
            Helper::Log($faultItem, 'log', [
                "action" => "location_changed",
                "created_by" => Auth::user(),
                "description" => 'changed location to '. RegistryService::build()->find($faultItem->catalog_id)?->name
            ]);
        }
        if($faultItem->wasChanged('employee_id')){
            Helper::Log($faultItem, 'log', [
                "action" => "assigned_to",
                "created_by" => Auth::user(),
                "description" => 'assigned '. ($this->getFaultItemName($faultItem)) .' to '. ucwords($faultItem->employee?->name)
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

    public function getFaultItemName(FaultItem $faultItem): string
    {
        return $faultItem->registry_breadcrumbs->pluck('name')->join(' ') ?? $faultItem->service?->name ?? 'item/service';
    }
}
