<?php

namespace App\Observers;

use App\Models\Admin\BusinessSettings;
use App\Models\Api\EntityEventMapping;
use App\Models\Api\Status;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;

class BusinessSettingsObserver
{
    /**
     * Handle the BusinessSettings "created" event.
     */
    public function created(BusinessSettings $businessSettings): void
    {
        $this->syncEventMappings($businessSettings);
    }

    /**
     * Handle the BusinessSettings "updated" event.
     */
    public function updated(BusinessSettings $businessSettings): void
    {
        $this->syncEventMappings($businessSettings);
    }

    /**
     * Handle the BusinessSettings "deleted" event.
     */
    public function deleted(BusinessSettings $businessSettings): void
    {
        //
    }

    /**
     * Handle the BusinessSettings "restored" event.
     */
    public function restored(BusinessSettings $businessSettings): void
    {
        //
    }

    /**
     * Handle the BusinessSettings "force deleted" event.
     */
    public function forceDeleted(BusinessSettings $businessSettings): void
    {
        //
    }

    /**
     * Sync EntityEventMappings based on unified completion status and actions
     *
     * @param BusinessSettings $businessSettings
     * @return void
     */
    protected function syncEventMappings(BusinessSettings $businessSettings): void
    {
        try {
            // Sync unified completion mapping
            if ($businessSettings->work_order_completion_status_id) {
                $this->syncCompletionMapping(
                    $businessSettings->work_order_completion_status_id,
                    $businessSettings->work_order_completion_actions ?? []
                );
            }

            Log::info("EntityEventMappings synced successfully for business settings");
        } catch (\Exception $e) {
            Log::error("Error syncing EntityEventMappings: " . $e->getMessage());
        }
    }

    /**
     * Sync unified completion mapping based on enabled actions
     *
     * @param int $statusId
     * @param array $completionActions
     * @return void
     */
    protected function syncCompletionMapping(int $statusId, array $completionActions): void
    {
        $status = Status::find($statusId);
        
        if (!$status) {
            Log::warning("Status not found for completion mapping: {$statusId}");
            return;
        }
        
        $statusName = strtolower($status->name);

        $statusChangedConfig = config('named_events.status_changed_to', []);
        $eventDescription = $statusChangedConfig['description'] ?? 'status changes to';
        $completionActionDefinition = Arr::get($statusChangedConfig, 'actions.work_order_completion', []);

        if (empty($completionActionDefinition)) {
            Log::warning("Work order completion action definition missing in named_events config.");
            return;
        }

        // Normalize legacy keys to ensure new configuration is persisted
        $payExceptionalCommissions = $completionActions['pay_exceptional_commissions']
            ?? $completionActions['calculate_commission']
            ?? false;

        $completionActions = array_merge(
            $completionActions,
            ['pay_exceptional_commissions' => (bool) $payExceptionalCommissions]
        );
        
        // Check if any actions are enabled
        $hasAnyActionEnabled = 
            ($completionActions['set_warranty_expiry'] ?? false) ||
            ($completionActions['mark_items_sold'] ?? false) ||
            ($completionActions['deduct_inventory'] ?? false) ||
            ($completionActions['pay_exceptional_commissions'] ?? false) ||
            ($completionActions['clear_location'] ?? false);
        
        // If no actions are enabled, delete any existing mapping
        if (!$hasAnyActionEnabled) {
            EntityEventMapping::where('entity_type', 'work_order')
                ->where('event_name', $eventDescription)
                ->where(function($query) use ($statusName) {
                    $query->whereJsonContains('inputs->status', $statusName)
                          ->orWhereJsonContains('inputs->status', [$statusName]);
                })
                ->delete();
            
            Log::info("Deleted completion mapping as no actions are enabled");
            return;
        }
        
        $actionConfigurable = $completionActionDefinition['configurable'] ?? [];
        $actionConfigurable['enabled_actions'] = $completionActions;

        $actionConditions = $completionActionDefinition['conditions'] ?? [];
        $actionConditions['status'] = [$statusName];

        $actions = [
            'work_order_completion' => array_merge($completionActionDefinition, [
                'configurable' => $actionConfigurable,
                'conditions' => $actionConditions,
            ]),
        ];
        
        // Find or create mapping
        $existingMapping = EntityEventMapping::where('entity_type', 'work_order')
            ->where('event_name', $eventDescription)
            ->where(function($query) use ($statusName) {
                $query->whereJsonContains('inputs->status', $statusName)
                      ->orWhereJsonContains('inputs->status', [$statusName]);
            })
            ->first();
        
        $mappingData = [
            'entity_type' => 'work_order',
            'event_name' => $eventDescription,
            'inputs' => [
                'status' => [$statusName],
            ],
            'actions' => $actions,
        ];
        
        if ($existingMapping) {
            $existingMapping->update($mappingData);
            Log::info("Updated unified completion mapping for status: {$statusName}", [
                'enabled_actions' => array_keys(array_filter($completionActions))
            ]);
        } else {
            EntityEventMapping::create($mappingData);
            Log::info("Created unified completion mapping for status: {$statusName}", [
                'enabled_actions' => array_keys(array_filter($completionActions))
            ]);
        }
    }
}
