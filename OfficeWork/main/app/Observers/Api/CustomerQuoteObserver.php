<?php

namespace App\Observers\Api;


use App\Facades\Helper;
use App\Models\Admin\CustomerQuote;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin\Attachment;
use Carbon\Carbon;

class CustomerQuoteObserver
{
    /**
     * Handle the CustomerQuote "created" event.
     */
    public function created(CustomerQuote $customerQuote): void
    {
        $status = $customerQuote->status;
        $workOrder = $customerQuote->workOrder;

        Helper::Log($workOrder,  'log',[
            "action" => "status",
            "label" => ucwords($status->name),
            "color" => ucwords($status->status_group->color),
            "created_by" => Auth::user(),
            "description" => 'created Quote '. $customerQuote->uid
        ]);
    }

    /**
     * Handle the CustomerQuote "updated" event.
     */
    public function updated(CustomerQuote $customerQuote): void
    {
        if ($customerQuote->wasChanged(['status_id'])) {
            $status = $customerQuote->status;
            Helper::Log($customerQuote->workOrder,  'log',[
                "action" => "status",
                "label" => ucwords($status->name),
                "color" => ucwords($status->status_group->color),
                "created_by" => Auth::user(),
                "description" => 'changed status Quote '. $customerQuote->uid
            ]);
        }
        if ($customerQuote->wasChanged(['signature']) && !is_null($customerQuote->signature)) {
          $WorkOrder = $customerQuote->workOrder;
          $attachment =  Attachment::updateOrCreate(['id' => $customerQuote->id], [
                'type' => 'attachment',
                 'metadata' => json_encode([
                        'created_by' => Auth::user(),
                        'files' => [json_decode($customerQuote->signature)],
                        'description' => 'collected signature for Quote '. $customerQuote->uid
                    ]),
                'created_by' => Auth::user()->id,
                'business_branch_id' => branch()->id,
                'created_at' => Carbon::now()
            ]);
            if($attachment->wasRecentlyCreated){
                $WorkOrder->attachments()->save($attachment);
            }   
        }
    }

    /**
     * Handle the CustomerQuote "deleted" event.
     */
    public function deleted(CustomerQuote $customerQuote): void
    {
        $workOrder = $customerQuote->workOrder;

        Helper::Log($workOrder,  'log',[
            "action" => "status",
            "created_by" => Auth::user(),
            "description" => 'deleted Quote '. $customerQuote->uid
        ]);
    }

    /**
     * Handle the CustomerQuote "restored" event.
     */
    public function restored(CustomerQuote $customerQuote): void
    {
        //
    }

    /**
     * Handle the CustomerQuote "force deleted" event.
     */
    public function forceDeleted(CustomerQuote $customerQuote): void
    {
        //
    }
}
