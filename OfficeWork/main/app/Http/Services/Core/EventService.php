<?php

namespace App\Http\Services\Core;

use App\Events\Api\SendNotification;
use App\Facades\Helper;
use App\Http\Services\Api\EntityEventMappingService;
use App\Http\Services\Api\PayrollService;
use App\Models\Api\CommissionRule;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class EventService
{
    /**
     * @param string $entityType
     * @param string $eventName
     * @param array $data
     * @return void
     */
    public static function dispatch(string $entityType, string $eventName, array $data): void
    {
        Log::info("*** EventService::dispatch CALLED ***", [
            'entity_type' => $entityType,
            'event_name' => $eventName,
            'entity_id' => $data['entity']->id ?? null,
            'status' => $data['status'] ?? null,
        ]);

        $eventsConfig = config('named_events', []);

        if (!isset($eventsConfig[$eventName])) {
            Log::warning("Event {$eventName} not found in configuration.");
            return;
        }

        $eventConfig = $eventsConfig[$eventName];
        if (!in_array($entityType, $eventConfig['allowed_entities'] ?? [])) {
            Log::warning("Entity {$entityType} not allowed for event {$eventName}.");
            return;
        }

        Log::info("Fetching entity event mappings", [
            'entity_type' => $entityType,
            'event_description' => $eventConfig['description'],
        ]);

        $mappings = EntityEventMappingService::build()->where('entity_type', $entityType)
            ->where('event_name', $eventConfig['description'])
            ->get();

        Log::info("Entity event mappings retrieved", [
            'mappings_count' => $mappings->count(),
        ]);

        foreach ($mappings as $mapping) {
            if (!static::validateInputs($mapping->inputs ?? [], $eventConfig['inputs'] ?? [])) {
                Log::warning("Invalid inputs for mapping ID {$mapping->id}.");
                continue;
            }

            foreach ($mapping->actions as $key => $action) {
                if (!isset($eventConfig['actions'][$key])) {
                    Log::warning("Invalid action type '{$key}' for event {$eventName}.");
                    continue;
                }

                $conditions = $action['conditions'] ?? [];
                
                Log::info("Checking conditions for action", [
                    'action_type' => $key,
                    'conditions' => $conditions,
                    'data_keys' => array_keys($data),
                    'status' => $data['status'] ?? 'not set',
                    'entity_status' => $data['entity']->status ?? 'not set'
                ]);
                
                if (!static::conditionsMet($conditions, $data)) {
                    Log::info("Conditions not met, skipping action", [
                        'action_type' => $key
                    ]);
                    continue;
                }
                
                Log::info("Conditions met, executing action", [
                    'action_type' => $key
                ]);

                switch ($key) {
                    case 'notification':
                        static::handleNotification($action, $data);
                        break;
                    case 'commission':
                        static::handleCommission($action, $eventConfig['actions']['commission'], $data, $mapping);
                        break;
                    case 'log_assignment':
                        static::handleLogAssignment($action, $eventConfig['actions']['log_assignment'], $data);
                        break;
                    case 'work_order_completion':
                        static::handleWorkOrderCompletion($action, $eventConfig['actions']['work_order_completion'] ?? [], $data);
                        break;
                    default:
                        Log::warning("Unknown action type: '{$key}' for event {$eventName}");
                }
            }
        }
    }

    /**
     * @param array $inputs
     * @param array $inputConfig
     * @return bool
     */
    protected static function validateInputs(array $inputs, array $inputConfig): bool
    {
        foreach ($inputConfig as $inputName => $config) {
            if ($config['required'] && !isset($inputs[$inputName])) {
                Log::error("Missing required input {$inputName}.");
                return false;
            }

            if (isset($inputs[$inputName])) {
                $validator = Validator::make(
                    [$inputName => $inputs[$inputName]],
                    [$inputName => $config['validation']]
                );
                if ($validator->fails()) {
                    Log::error("Invalid input {$inputName}: " . $validator->errors()->first());
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * @param array $conditions
     * @param array $data
     * @return bool
     */
    protected static function conditionsMet(array $conditions, array $data): bool
    {
        if (empty($conditions)) {
            Log::info("No conditions specified, allowing action to proceed");
            return true;
        }

        foreach ($conditions as $key => $value) {
            $actualValue = Arr::get($data, $key);
            
            Log::info("Evaluating condition", [
                'condition_key' => $key,
                'expected_value' => $value,
                'actual_value' => $actualValue,
                'actual_value_type' => gettype($actualValue)
            ]);
            
            // Convert actualValue to lowercase if it's not empty and is a string
            if (!empty($actualValue) && is_string($actualValue)) {
                $actualValue = strtolower($actualValue);
            }
            
            if (is_array($value)) {
                // Normalize array values to lowercase for comparison
                $normalizedValues = array_map(function($v) {
                    return is_string($v) ? strtolower($v) : $v;
                }, $value);
                
                if (!in_array($actualValue, $normalizedValues)) {
                    Log::info("Condition failed (array check)", [
                        'condition_key' => $key,
                        'actual_value' => $actualValue,
                        'expected_values' => $normalizedValues
                    ]);
                    return false;
                }
            } elseif ($actualValue != (is_string($value) ? strtolower($value) : $value)) {
                Log::info("Condition failed (value check)", [
                    'condition_key' => $key,
                    'actual_value' => $actualValue,
                    'expected_value' => is_string($value) ? strtolower($value) : $value
                ]);
                return false;
            }
            
            Log::info("Condition passed", [
                'condition_key' => $key
            ]);
        }
        return true;
    }


    /**
     * @param array $action
     * @param array $data
     * @return void
     */
    protected static function handleNotification(array $action, array $data): void
    {
        try {
            $configurable = $action['configurable'];
            $template = $configurable['template'];
            $subject = $configurable['subject'];
            $send_as = $configurable['channels'];

            if (!$template) {
                Log::error("Template not found for notification.");
                return;
            }

            $recipient = Arr::get($data, 'recipient');
            if (!$recipient) {
                Log::error("Recipient not found for notification in event.");
                return;
            }

            $html = replaceVariables($template,
                tenant(),
                Arr::get($data, 'entity'),
                Arr::get($data, 'customer'),
                Arr::get($data, 'item'),
                Arr::get($data, 'quote'),
                Arr::get($data, 'customer_quote'),
                Arr::get($data, 'invoice')
            );

            Log::info("Dispatching SendNotification event", [
                'send_as' => $send_as,
                'recipient' => $recipient,
                'subject' => $subject
            ]);

            SendNotification::dispatch($send_as, $recipient, $subject, $html);

            Log::info("SendNotification event dispatched successfully");
        } catch (\Exception $e) {
            Log::error("Unexpected error handling notification: " . $e->getMessage(), [
                'action' => $action,
                'data' => $data,
                'exception' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * @param array $action
     * @param array $commissionConfig
     * @param array $data
     * @param object $mapping
     * @return void
     */
    protected static function handleCommission(array $action, array $commissionConfig, array $data, $mapping): void
    {
        try {
            Log::info("=== HANDLE COMMISSION TRIGGERED ===", [
                'action' => $action,
                'commission_config' => $commissionConfig,
                'has_entity' => isset($data['entity']),
                'mapping_id' => $mapping->id,
                'mapping_event_name' => $mapping->event_name,
                'mapping_entity_type' => $mapping->entity_type,
            ]);

            if (!isset($data['entity'])) {
                Log::error("Entity not found for commission.", [
                    'data_keys' => array_keys($data),
                ]);
                return;
            }

            $entity = $data['entity'];
            $employee = $entity->employee ?? null;

            Log::info("Commission Entity and Employee Check", [
                'entity_type' => get_class($entity),
                'entity_id' => $entity->id ?? null,
                'has_employee' => !is_null($employee),
                'employee_id' => $employee?->id ?? null,
            ]);

            if (!$employee) {
                Log::warning("No employee found for commission on entity.", [
                    'entity_type' => get_class($entity),
                    'entity_id' => $entity->id ?? null,
                ]);
                return;
            }

            Log::info("Calling Helper::applyCommission", [
                'entity_type' => get_class($entity),
                'entity_id' => $entity->id,
                'employee_id' => $employee->id,
                'mapping_data' => [
                    'event_name' => $mapping->event_name,
                    'entity_type' => $mapping->entity_type,
                    'inputs' => $mapping->inputs,
                ]
            ]);

            Helper::applyCommission($entity, $mapping, $employee);

            Log::info("=== HANDLE COMMISSION COMPLETED ===");
        } catch (\Exception $e) {
            Log::error("Unexpected error handling commission: " . $e->getMessage(), [
                'action' => $action,
                'data' => $data,
                'exception' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * @param array $action
     * @param array $logConfig
     * @param array $data
     * @return void
     */
    protected static function handleLogAssignment(array $action, array $logConfig, array $data): void
    {
        try {
            if (!isset($data['entity'])) {
                Log::error("Entity not found for log assignment.");
                return;
            }

            $entity = $data['entity'];
            $assignedUser = $data['assigned_user'] ?? null;

            if (!$assignedUser) {
                Log::warning("No assigned user found for log assignment.");
                return;
            }

            Helper::Log($entity, 'log', [
                "action" => "assignment",
                "label" => "Assigned to " . $assignedUser->name,
                "color" => "#4CAF50",
                "created_by" => auth()->user(),
                "description" => "Assigned to {$assignedUser->name}"
            ]);
        } catch (\Exception $e) {
            Log::error("Unexpected error handling log assignment: " . $e->getMessage(), [
                'action' => $action,
                'data' => $data,
                'exception' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Process warranty expiry for a single quote item
     * 
     * @param object $quoteItem
     * @param \Carbon\Carbon $currentDateTime
     * @return array ['modified' => bool, 'processed' => bool, 'expiry_date' => string|null]
     */
    protected static function processWarrantyExpiry($quoteItem, $currentDateTime): array
    {
        $result = ['modified' => false, 'processed' => false, 'expiry_date' => null];
        
        // Skip if already processed
        if ($quoteItem->warranty_actions_processed_at) {
            Log::info("Warranty already processed, skipping", [
                'quote_item_id' => $quoteItem->id,
                'processed_at' => $quoteItem->warranty_actions_processed_at
            ]);
            return $result;
        }
        
        // Check if warranty is enabled
        if (!$quoteItem->is_warranty_enabled || !$quoteItem->warranty || !is_array($quoteItem->warranty)) {
            return $result;
        }
        
        $warrantyInfo = $quoteItem->warranty;
        
        // Validate warranty info has required fields
        if (!isset($warrantyInfo['type']) || !isset($warrantyInfo['value'])) {
            Log::warning("Incomplete warranty data for quote item", [
                'quote_item_id' => $quoteItem->id,
                'warranty_info' => $warrantyInfo
            ]);
            return $result;
        }
        
        // Calculate warranty expiry based on type
        $warrantyType = strtolower($warrantyInfo['type']);
        $warrantyValue = (int) $warrantyInfo['value'];
        $warrantyExpiryDate = null;
        
        switch ($warrantyType) {
            case 'days':
            case 'day':
                $warrantyExpiryDate = now()->addDays($warrantyValue);
                break;
            case 'months':
            case 'month':
                $warrantyExpiryDate = now()->addMonths($warrantyValue);
                break;
            case 'years':
            case 'year':
                $warrantyExpiryDate = now()->addYears($warrantyValue);
                break;
            default:
                Log::warning("Unknown warranty type: {$warrantyType}, defaulting to days", [
                    'quote_item_id' => $quoteItem->id
                ]);
                $warrantyExpiryDate = now()->addDays($warrantyValue);
        }
        
        if ($warrantyExpiryDate) {
            $quoteItem->warranty_expiry = $warrantyExpiryDate->format('Y-m-d H:i:s');
            $quoteItem->warranty_actions_processed_at = $currentDateTime;
            
            $result['modified'] = true;
            $result['processed'] = true;
            $result['expiry_date'] = $warrantyExpiryDate->format('Y-m-d');
            
            Log::info("Warranty expiry set", [
                'quote_item_id' => $quoteItem->id,
                'warranty_expiry' => $warrantyExpiryDate->format('Y-m-d')
            ]);
        }
        
        return $result;
    }
    
    /**
     * Mark serial numbers as sold for a single quote item
     * 
     * @param object $quoteItem
     * @param \Carbon\Carbon $currentDateTime
     * @return array ['modified' => bool, 'count' => int]
     */
    protected static function processMarkItemsSold($quoteItem, $currentDateTime): array
    {
        $result = ['modified' => false, 'count' => 0];
        
        // Skip if already marked
        if ($quoteItem->sell_at_marked_at) {
            Log::info("Items already marked as sold, skipping", [
                'quote_item_id' => $quoteItem->id,
                'marked_at' => $quoteItem->sell_at_marked_at
            ]);
            return $result;
        }
        
        $serialNumbers = $quoteItem->serial_numbers;
        if (!$serialNumbers || $serialNumbers->count() === 0) {
            return $result;
        }
        
        $markedCount = 0;
        foreach ($serialNumbers as $serialNumber) {
            if (!$serialNumber->sell_at) {
                $serialNumber->sell_at = $currentDateTime;
                $serialNumber->saveQuietly();
                $markedCount++;
            }
        }
        
        if ($markedCount > 0) {
            $quoteItem->sell_at_marked_at = $currentDateTime;
            $result['modified'] = true;
            $result['count'] = $markedCount;
            
            Log::info("Serial numbers updated with sell_at", [
                'quote_item_id' => $quoteItem->id,
                'serial_numbers_marked' => $markedCount
            ]);
        }
        
        return $result;
    }
    
    /**
     * Deduct inventory for a single quote item
     * 
     * @param object $quoteItem
     * @param \Carbon\Carbon $currentDateTime
     * @return array ['modified' => bool, 'quantity' => int]
     */
    protected static function processInventoryDeduction($quoteItem, $currentDateTime): array
    {
        $result = ['modified' => false, 'quantity' => 0];
        
        // Skip if already deducted
        if ($quoteItem->inventory_deducted_at) {
            Log::info("Inventory already deducted, skipping", [
                'quote_item_id' => $quoteItem->id,
                'deducted_at' => $quoteItem->inventory_deducted_at
            ]);
            return $result;
        }
        
        // Skip if no inventory item or quantity
        if (!$quoteItem->inventory_item_id || $quoteItem->quantity <= 0) {
            return $result;
        }
        
        $branchInventory = \App\Models\Admin\BranchInventory::where('inventory_item_id', $quoteItem->inventory_item_id)
            ->where('business_branch_id', $quoteItem->business_branch_id)
            ->first();
        
        if (!$branchInventory) {
            Log::warning("Branch inventory not found for quote item", [
                'quote_item_id' => $quoteItem->id,
                'inventory_item_id' => $quoteItem->inventory_item_id,
                'business_branch_id' => $quoteItem->business_branch_id
            ]);
            return $result;
        }
        
        $previousStock = $branchInventory->in_order_quantity;
        $branchInventory->in_order_quantity = max(0, $branchInventory->in_order_quantity - $quoteItem->quantity);
        $branchInventory->saveQuietly();
        
        $quoteItem->inventory_deducted_at = $currentDateTime;
        $result['modified'] = true;
        $result['quantity'] = $quoteItem->quantity;
        
        Log::info("Branch inventory stock deducted", [
            'quote_item_id' => $quoteItem->id,
            'branch_inventory_id' => $branchInventory->id,
            'previous_stock' => $previousStock,
            'deducted_quantity' => $quoteItem->quantity,
            'new_stock' => $branchInventory->in_order_quantity
        ]);
        
        return $result;
    }

    /**
     * Handle unified work order completion with all enabled actions
     * 
     * @param array $action
     * @param array $completionConfig
     * @param array $data
     * @return void
     */
    protected static function handleWorkOrderCompletion(array $action, array $completionConfig, array $data): void
    {
        try {
            if (!isset($data['entity'])) {
                Log::error("Entity not found for work order completion.");
                return;
            }

            $entity = $data['entity'];
            
            if (!$entity->quote || !$entity->quote->quoteItems) {
                Log::warning("No quote or quote items found for work order completion");
                return;
            }

            $relations = [
                'quote.quoteItems.inventory_item.inventory',
                'quote.quoteItems.inventory_item.inventory.category',
                'quote.quoteItems.user',
                'quote.quoteItems.children',
            ];

            if (method_exists($entity, 'employee')) {
                $relations[] = 'employee';
            }

            $entity->loadMissing($relations);
            
            // Get enabled actions from the mapping configurable
            $enabledActions = $action['configurable']['enabled_actions'] ?? [];

            if (!array_key_exists('pay_exceptional_commissions', $enabledActions)
                && array_key_exists('calculate_commission', $enabledActions)) {
                $enabledActions['pay_exceptional_commissions'] = $enabledActions['calculate_commission'];
            }
            
            $setWarrantyExpiry = $enabledActions['set_warranty_expiry'] ?? false;
            $markItemsSold = $enabledActions['mark_items_sold'] ?? false;
            $deductInventory = $enabledActions['deduct_inventory'] ?? false;
            $payExceptionalCommissions = $enabledActions['pay_exceptional_commissions'] ?? false;
            $clearLocation = $enabledActions['clear_location'] ?? false;
            
            Log::info("Work order completion triggered with actions", [
                'set_warranty_expiry' => $setWarrantyExpiry,
                'mark_items_sold' => $markItemsSold,
                'deduct_inventory' => $deductInventory,
                'pay_exceptional_commissions' => $payExceptionalCommissions,
                'clear_location' => $clearLocation
            ]);

            $exceptionalCommissionRules = $payExceptionalCommissions
                ? CommissionRule::query()
                    ->where('commission_type', 'exceptional')
                    ->get()
                : collect();

            if ($payExceptionalCommissions) {
                Log::info("Exceptional commission rules loaded", [
                    'rules_count' => $exceptionalCommissionRules->count(),
                ]);
            }

            $exceptionalPayouts = [];
            
            $warrantyItemsProcessed = 0;
            $warrantyDates = [];
            $totalSerialNumbersUpdated = 0;
            $totalInventoryDeducted = 0;
            
            // Process all quote items
            foreach ($entity->quote->quoteItems as $quoteItem) {
                $currentDateTime = now();
                $itemModified = false;
                
                // Process warranty expiry
                if ($setWarrantyExpiry) {
                    $warrantyResult = static::processWarrantyExpiry($quoteItem, $currentDateTime);
                    if ($warrantyResult['processed']) {
                        $warrantyItemsProcessed++;
                        $warrantyDates[] = $warrantyResult['expiry_date'];
                    }
                    $itemModified = $itemModified || $warrantyResult['modified'];
                }
                
                // Mark items as sold
                if ($markItemsSold) {
                    $soldResult = static::processMarkItemsSold($quoteItem, $currentDateTime);
                    $totalSerialNumbersUpdated += $soldResult['count'];
                    $itemModified = $itemModified || $soldResult['modified'];
                }
                
                // Deduct inventory
                if ($deductInventory) {
                    $inventoryResult = static::processInventoryDeduction($quoteItem, $currentDateTime);
                    $totalInventoryDeducted += $inventoryResult['quantity'];
                    $itemModified = $itemModified || $inventoryResult['modified'];
                }

                if ($payExceptionalCommissions && $exceptionalCommissionRules->isNotEmpty()) {
                    $itemExceptionalResults = static::determineExceptionalCommissionsForQuoteItem(
                        $entity,
                        $quoteItem,
                        $exceptionalCommissionRules,
                        $entity->employee ?? null
                    );

                    if (!empty($itemExceptionalResults)) {
                        $itemExceptionalTotal = 0.0;

                        foreach ($itemExceptionalResults as $result) {
                            $key = $result['employee']->id . ':' . $result['rule']->id;

                            if (!isset($exceptionalPayouts[$key])) {
                                $exceptionalPayouts[$key] = [
                                    'employee' => $result['employee'],
                                    'rule' => $result['rule'],
                                    'amount' => 0.0,
                                ];
                            }

                            $exceptionalPayouts[$key]['amount'] += $result['amount'];
                            $itemExceptionalTotal += $result['amount'];
                        }

                        Log::info("Exceptional commission calculated for quote item", [
                            'quote_item_id' => $quoteItem->id,
                            'item_exceptional_total' => $itemExceptionalTotal,
                        ]);
                    }
                }
                
                // Only save if the item was modified
                if ($itemModified) {
                    $quoteItem->saveQuietly();
                }
            }

            if ($payExceptionalCommissions && !empty($exceptionalPayouts)) {
                static::applyExceptionalCommissionPayoutsForEntity($entity, $exceptionalPayouts);
            }
            
            // Handle location clearing
            if ($clearLocation) {
                static::handleClearLocation($action, [], $data);
            }
            
            
        } catch (\Exception $e) {
            Log::error("Unexpected error handling work order completion: " . $e->getMessage(), [
                'action' => $action,
                'data' => $data,
                'exception' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Determine the exceptional commission payouts for a single quote item.
     *
     * @param mixed $parentEntity
     * @param \App\Models\Admin\QuoteItem $quoteItem
     * @param Collection $rules
     * @param \App\Models\Admin\User|null $fallbackEmployee
     * @return array<int, array{employee: \App\Models\Admin\User, rule: CommissionRule, amount: float}>
     */
    protected static function determineExceptionalCommissionsForQuoteItem($parentEntity, $quoteItem, Collection $rules, $fallbackEmployee = null): array
    {
        try {
            $quoteItem->loadMissing(['inventory_item.inventory.category', 'user', 'children']);

            $parentEmployee = $fallbackEmployee;

            if (!$parentEmployee && method_exists($parentEntity, 'employee')) {
                $parentEmployee = $parentEntity->employee;
            }

            $assignedEmployee = $quoteItem->user
                ?? $parentEmployee;

            if (!$assignedEmployee) {
                Log::info("Skipping exceptional commission - no employee assigned", [
                    'quote_item_id' => $quoteItem->id,
                    'entity_type' => is_object($parentEntity) ? get_class($parentEntity) : gettype($parentEntity),
                    'entity_id' => $parentEntity->id ?? null,
                ]);
                return [];
            }

            $matchingRule = static::findExceptionalCommissionRuleForQuoteItem($quoteItem, $rules);

            if (!$matchingRule) {
                Log::info("No exceptional commission rule matched for quote item", [
                    'quote_item_id' => $quoteItem->id,
                    'inventory_id' => optional($quoteItem->inventory_item->inventory)->id,
                    'inventory_name' => optional($quoteItem->inventory_item->inventory)->name,
                ]);
                return [];
            }

            $total = (float) ($quoteItem->subtotal ?? 0);
            $profit = static::calculateQuoteItemProfitWithChildren($quoteItem);

            $amount = calculateCommission($total, $matchingRule, [
                'profit' => $profit,
            ]);

            if ($amount <= 0) {
                Log::info("Exceptional commission amount is zero or negative, skipping", [
                    'quote_item_id' => $quoteItem->id,
                    'commission_rule_id' => $matchingRule->id,
                    'calculated_amount' => $amount,
                ]);
                return [];
            }

            return [[
                'employee' => $assignedEmployee,
                'rule' => $matchingRule,
                'amount' => $amount,
            ]];
        } catch (\Throwable $e) {
            Log::error("Error calculating exceptional commission for quote item: " . $e->getMessage(), [
                'quote_item_id' => $quoteItem->id ?? null,
                'entity_type' => is_object($parentEntity) ? get_class($parentEntity) : gettype($parentEntity),
                'entity_id' => $parentEntity->id ?? null,
                'exception' => $e->getTraceAsString(),
            ]);

            return [];
        }
    }

    /**
     * Pay exceptional commissions for any quote-based entity.
     *
     * @param mixed $entity
     * @param Collection|null $rules
     * @return void
     */
    public static function payExceptionalCommissionsForEntity($entity, ?Collection $rules = null): void
    {
        try {
            if (!$entity || !isset($entity->quote) || !$entity->quote || !$entity->quote->quoteItems) {
                Log::info("Entity missing quote or quote items; skipping exceptional commission processing", [
                    'entity_type' => is_object($entity) ? get_class($entity) : gettype($entity),
                    'entity_id' => $entity->id ?? null,
                ]);
                return;
            }

            $entity->loadMissing([
                'quote.quoteItems.inventory_item.inventory',
                'quote.quoteItems.inventory_item.inventory.category',
                'quote.quoteItems.user',
                'quote.quoteItems.children',
            ]);

            $rules = $rules ?? CommissionRule::query()
                ->where('commission_type', 'exceptional')
                ->get();

            if ($rules->isEmpty()) {
                Log::info("No exceptional commission rules found; skipping payout", [
                    'entity_type' => get_class($entity),
                    'entity_id' => $entity->id ?? null,
                ]);
                return;
            }

            $payouts = [];

            foreach ($entity->quote->quoteItems as $quoteItem) {
                $results = static::determineExceptionalCommissionsForQuoteItem(
                    $entity,
                    $quoteItem,
                    $rules,
                    $entity->employee ?? null
                );

                if (empty($results)) {
                    continue;
                }

                foreach ($results as $result) {
                    $key = $result['employee']->id . ':' . $result['rule']->id;

                    if (!isset($payouts[$key])) {
                        $payouts[$key] = [
                            'employee' => $result['employee'],
                            'rule' => $result['rule'],
                            'amount' => 0.0,
                        ];
                    }

                    $payouts[$key]['amount'] += $result['amount'];
                }
            }

            if (!empty($payouts)) {
                static::applyExceptionalCommissionPayoutsForEntity($entity, $payouts);
            }
        } catch (\Throwable $e) {
            Log::error("Error paying exceptional commissions: " . $e->getMessage(), [
                'entity_type' => is_object($entity) ? get_class($entity) : gettype($entity),
                'entity_id' => $entity->id ?? null,
                'exception' => $e->getTraceAsString(),
            ]);
        }
    }

    /**
     * Locate an exceptional commission rule that matches the provided quote item.
     *
     * @param \App\Models\Admin\QuoteItem $quoteItem
     * @param Collection $rules
     * @return CommissionRule|null
     */
    protected static function findExceptionalCommissionRuleForQuoteItem($quoteItem, Collection $rules): ?CommissionRule
    {
        $inventoryItem = $quoteItem->inventory_item;
        $inventory = $inventoryItem?->inventory;

        $inventoryId = $inventory?->id;
        $inventoryName = $inventory?->name;
        $inventoryCategoryId = $inventory?->inventory_category_id;
        $inventoryCategoryName = optional($inventory?->category)->name;

        $quoteItemName = $quoteItem->name;

        return $rules->first(function (CommissionRule $rule) use (
            $inventoryId,
            $inventoryName,
            $inventoryCategoryId,
            $inventoryCategoryName,
            $quoteItemName
        ) {
            $metadata = static::normalizeCommissionMetadata($rule->metadata);
            $entity = strtolower((string) ($metadata['entity'] ?? ''));

            if ($entity === 'inventory') {
                $metadataInventoryId = (string) (Arr::get($metadata, 'inventory.id') ?? Arr::get($metadata, 'inventory_id'));
                if ($metadataInventoryId && $inventoryId && $metadataInventoryId === (string) $inventoryId) {
                    return true;
                }

                $metadataInventoryName = Arr::get($metadata, 'inventory.name') ?? Arr::get($metadata, 'inventory');
                if ($metadataInventoryName) {
                    $normalizedMetadataName = strtolower((string) $metadataInventoryName);
                    if ($inventoryName && $normalizedMetadataName === strtolower((string) $inventoryName)) {
                        return true;
                    }
                    if ($quoteItemName && $normalizedMetadataName === strtolower((string) $quoteItemName)) {
                        return true;
                    }
                }
            }

            if ($entity === 'inventory_category') {
                $metadataCategoryId = (string) (Arr::get($metadata, 'inventory_category.id') ?? Arr::get($metadata, 'inventory_category_id'));
                if ($metadataCategoryId && $inventoryCategoryId && $metadataCategoryId === (string) $inventoryCategoryId) {
                    return true;
                }

                $metadataCategoryName = Arr::get($metadata, 'inventory_category.name') ?? Arr::get($metadata, 'inventory_category');
                if ($metadataCategoryName && $inventoryCategoryName) {
                    if (strtolower((string) $metadataCategoryName) === strtolower((string) $inventoryCategoryName)) {
                        return true;
                    }
                }
            }

            return false;
        });
    }

    /**
     * Apply the aggregated exceptional commission payouts to the given entity.
     *
     * @param mixed $entity
     * @param array<int, array{employee: \App\Models\Admin\User, rule: CommissionRule, amount: float}> $payouts
     * @return void
     */
    protected static function applyExceptionalCommissionPayoutsForEntity($entity, array $payouts): void
    {
        foreach ($payouts as $payload) {
            $employee = $payload['employee'] ?? null;
            $rule = $payload['rule'] ?? null;
            $amount = (float) ($payload['amount'] ?? 0);

            if (!$employee || !$rule || $amount <= 0) {
                continue;
            }

            if (!is_object($entity) || !method_exists($entity, 'commissions')) {
                Log::warning("Entity cannot accept commissions", [
                    'entity_type' => is_object($entity) ? get_class($entity) : gettype($entity),
                ]);
                continue;
            }

            $existing = $entity->commissions()
                ->where('employee_id', $employee->id)
                ->where('commission_rule_id', $rule->id)
                ->whereHas('payroll', function ($query) {
                    $query->where('status', 'unpaid');
                })
                ->first();

            if ($existing) {
                if (abs($existing->amount - $amount) < 0.0001) {
                    Log::info("Exceptional commission unchanged", [
                        'entity_type' => get_class($entity),
                        'entity_id' => $entity->id ?? null,
                        'commission_id' => $existing->id,
                        'employee_id' => $employee->id,
                        'commission_rule_id' => $rule->id,
                        'amount' => $amount,
                    ]);
                    continue;
                }

                $existing->update(['amount' => $amount]);

                if ($existing->payroll) {
                    $existing->payroll->update([
                        'amount' => $amount,
                        'status' => 'unpaid',
                    ]);
                } else {
                    PayrollService::create([
                        'amount' => $amount,
                        'description' => $rule->description ?? 'Exceptional Commission',
                        'employee_id' => $employee->id,
                        'commission_id' => $existing->id,
                        'status' => 'unpaid',
                    ]);
                }

                Log::info("Exceptional commission updated", [
                    'entity_type' => get_class($entity),
                    'entity_id' => $entity->id ?? null,
                    'commission_id' => $existing->id,
                    'employee_id' => $employee->id,
                    'commission_rule_id' => $rule->id,
                    'amount' => $amount,
                ]);

                continue;
            }

            $commission = $entity->commissions()->create([
                'commission_rule_id' => $rule->id,
                'employee_id' => $employee->id,
                'amount' => $amount,
            ]);

            PayrollService::create([
                'amount' => $amount,
                'description' => $rule->description ?? 'Exceptional Commission',
                'employee_id' => $employee->id,
                'commission_id' => $commission->id,
                'status' => 'unpaid',
            ]);

            Log::info("Exceptional commission created", [
                'entity_type' => get_class($entity),
                'entity_id' => $entity->id ?? null,
                'commission_id' => $commission->id,
                'employee_id' => $employee->id,
                'commission_rule_id' => $rule->id,
                'amount' => $amount,
            ]);
        }
    }

    /**
     * Normalize commission rule metadata into an array format.
     *
     * @param mixed $metadata
     * @return array
     */
    protected static function normalizeCommissionMetadata(mixed $metadata): array
    {
        if ($metadata instanceof \Illuminate\Contracts\Support\Arrayable) {
            $metadata = $metadata->toArray();
        } elseif (is_string($metadata)) {
            $decoded = json_decode($metadata, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $metadata = $decoded;
            }
        }

        if (!is_array($metadata)) {
            $metadata = (array) $metadata;
        }

        return $metadata;
    }

    /**
     * Calculate the profit for a quote item including its children.
     *
     * @param \App\Models\Admin\QuoteItem|null $quoteItem
     * @return float
     */
    protected static function calculateQuoteItemProfitWithChildren($quoteItem): float
    {
        if (!$quoteItem) {
            return 0.0;
        }

        $quantity = (float) ($quoteItem->quantity ?? 1);
        $quantity = $quantity === 0.0 ? 1.0 : $quantity;
        $cost = (float) ($quoteItem->cost ?? 0);
        $lineCost = $cost * $quantity;
        $profit = (float) ($quoteItem->subtotal ?? 0) - $lineCost;

        $quoteItem->loadMissing('children');

        if ($quoteItem->relationLoaded('children') && $quoteItem->children->isNotEmpty()) {
            foreach ($quoteItem->children as $child) {
                $profit += static::calculateQuoteItemProfitWithChildren($child);
            }
        }

        return $profit;
    }

    /**
     * Handle warranty expiry date calculation when warranty status is assigned
     * 
     * @param array $action
     * @param array $warrantyConfig
     * @param array $data
     * @return void
     */
    protected static function handleWarrantyCalculation(array $action, array $warrantyConfig, array $data): void
    {
        try {
            if (!isset($data['entity'])) {
                Log::error("Entity not found for warranty calculation.");
                return;
            }

            $entity = $data['entity'];
            
            if (!$entity->quote || !$entity->quote->quoteItems) {
                Log::warning("No quote or quote items found for warranty calculation");
                return;
            }
            
            // Get business settings to check which actions are enabled
            $businessSettings = \App\Models\Admin\BusinessSettings::first();
            $completionActions = $businessSettings->work_order_completion_actions ?? [];
            
            $setWarrantyExpiry = $completionActions['set_warranty_expiry'] ?? false;
            $markItemsSold = $completionActions['mark_items_sold'] ?? false;
            $deductInventory = $completionActions['deduct_inventory'] ?? false;
            
            Log::info("Warranty calculation triggered with actions", [
                'set_warranty_expiry' => $setWarrantyExpiry,
                'mark_items_sold' => $markItemsSold,
                'deduct_inventory' => $deductInventory
            ]);
            
            $warrantyItemsProcessed = 0;
            $warrantyDates = [];
            $totalSerialNumbersUpdated = 0;
            $totalInventoryDeducted = 0;
            
            // Process all quote items with warranty enabled
            foreach ($entity->quote->quoteItems as $quoteItem) {
                // Check if this quote item has already been processed (Idempotency check)
                if ($quoteItem->warranty_actions_processed_at) {
                    Log::info("Quote item already processed, skipping", [
                        'quote_item_id' => $quoteItem->id,
                        'processed_at' => $quoteItem->warranty_actions_processed_at
                    ]);
                    continue;
                }
                
                if (!$quoteItem->is_warranty_enabled || !$quoteItem->warranty || !is_array($quoteItem->warranty)) {
                    continue;
                }
                
                $warrantyInfo = $quoteItem->warranty;
                
                // Validate warranty info has required fields
                if (!isset($warrantyInfo['type']) || !isset($warrantyInfo['value'])) {
                    Log::warning("Incomplete warranty data for quote item", [
                        'quote_item_id' => $quoteItem->id,
                        'warranty_info' => $warrantyInfo
                    ]);
                    continue;
                }
                
                // Calculate warranty expiry based on type
                $warrantyType = strtolower($warrantyInfo['type']);
                $warrantyValue = (int) $warrantyInfo['value'];
                $warrantyExpiryDate = null;
                
                switch ($warrantyType) {
                    case 'days':
                    case 'day':
                        $warrantyExpiryDate = now()->addDays($warrantyValue);
                        break;
                    case 'months':
                    case 'month':
                        $warrantyExpiryDate = now()->addMonths($warrantyValue);
                        break;
                    case 'years':
                    case 'year':
                        $warrantyExpiryDate = now()->addYears($warrantyValue);
                        break;
                    default:
                        Log::warning("Unknown warranty type: {$warrantyType}, defaulting to days", [
                            'quote_item_id' => $quoteItem->id
                        ]);
                        $warrantyExpiryDate = now()->addDays($warrantyValue);
                }
                
                if ($warrantyExpiryDate) {
                    $currentDateTime = now();
                    
                    // Only set warranty expiry if enabled
                    if ($setWarrantyExpiry) {
                        $quoteItem->warranty_expiry = $warrantyExpiryDate->format('Y-m-d H:i:s');
                        $warrantyItemsProcessed++;
                        $warrantyDates[] = $warrantyExpiryDate->format('Y-m-d');
                    }
                    
                    // Mark as processed
                    $quoteItem->warranty_actions_processed_at = $currentDateTime;
                    
                    // Update sell_at for all serial numbers associated with this quote item (if enabled)
                    if ($markItemsSold) {
                        $serialNumbers = $quoteItem->serial_numbers;
                        if ($serialNumbers && $serialNumbers->count() > 0) {
                            foreach ($serialNumbers as $serialNumber) {
                                if (!$serialNumber->sell_at) { // Only update if not already set
                                    $serialNumber->sell_at = $currentDateTime;
                                    $serialNumber->saveQuietly();
                                    $totalSerialNumbersUpdated++;
                                }
                            }
                            
                            $quoteItem->sell_at_marked_at = $currentDateTime;
                            
                            Log::info("Serial numbers updated with sell_at", [
                                'quote_item_id' => $quoteItem->id,
                                'serial_numbers_count' => $serialNumbers->count(),
                                'sell_at' => $currentDateTime->format('Y-m-d H:i:s')
                            ]);
                        }
                    }
                    
                    // Deduct quantity from branch inventory (if enabled)
                    if ($deductInventory && $quoteItem->inventory_item_id && $quoteItem->quantity > 0) {
                        $branchInventory = \App\Models\Admin\BranchInventory::where('inventory_item_id', $quoteItem->inventory_item_id)
                            ->where('business_branch_id', $quoteItem->business_branch_id)
                            ->first();
                        
                        if ($branchInventory) {
                            $previousStock = $branchInventory->in_stock_quantity;
                            $branchInventory->in_stock_quantity = max(0, $branchInventory->in_stock_quantity - $quoteItem->quantity);
                            $branchInventory->saveQuietly();
                            
                            // Track the deduction in quote item
                            $quoteItem->inventory_deducted_at = $currentDateTime;
                            $totalInventoryDeducted += $quoteItem->quantity;
                            
                            Log::info("Branch inventory stock deducted", [
                                'quote_item_id' => $quoteItem->id,
                                'branch_inventory_id' => $branchInventory->id,
                                'previous_stock' => $previousStock,
                                'deducted_quantity' => $quoteItem->quantity,
                                'new_stock' => $branchInventory->in_stock_quantity
                            ]);
                        } else {
                            Log::warning("Branch inventory not found for quote item", [
                                'quote_item_id' => $quoteItem->id,
                                'inventory_item_id' => $quoteItem->inventory_item_id,
                                'business_branch_id' => $quoteItem->business_branch_id
                            ]);
                        }
                    }
                    
                    // Save all tracking fields
                    $quoteItem->saveQuietly();
                    
                    Log::info("Warranty calculation completed for item", [
                        'quote_item_name' => $quoteItem->name,
                        'warranty_expiry_date' => $setWarrantyExpiry ? $warrantyExpiryDate->format('Y-m-d') : 'not set',
                        'serial_numbers_marked' => $markItemsSold,
                        'inventory_deducted' => $deductInventory
                    ]);
                }
            }
            
            // Build description based on what actions were performed
            $descriptionParts = [];
            
            if ($warrantyItemsProcessed > 0 && $setWarrantyExpiry) {
                $uniqueDates = array_unique($warrantyDates);
                $datesList = implode(', ', $uniqueDates);
                $descriptionParts[] = "Warranty expiry dates set for {$warrantyItemsProcessed} item(s): {$datesList}";
            }
            
            if ($totalSerialNumbersUpdated > 0 && $markItemsSold) {
                $descriptionParts[] = "{$totalSerialNumbersUpdated} serial number(s) marked as sold";
            }
            
            if ($totalInventoryDeducted > 0 && $deductInventory) {
                $descriptionParts[] = "{$totalInventoryDeducted} unit(s) deducted from inventory";
            }
            
            if (!empty($descriptionParts)) {
                $description = implode(" | ", $descriptionParts);
                
                Helper::Log($entity, 'log', [
                    "created_by" => auth()->user(),
                    "description" => $description
                ]);
                
                Log::info("Warranty calculation process completed", [
                    'entity_id' => $entity->id,
                    'items_processed' => $warrantyItemsProcessed,
                    'serial_numbers_updated' => $totalSerialNumbersUpdated,
                    'inventory_deducted' => $totalInventoryDeducted,
                    'warranty_dates' => $warrantyDates
                ]);
            } else {
                Log::warning("No warranty enabled quote items found or no actions enabled", [
                    'entity_id' => $entity->id,
                    'quote_items_count' => $entity->quote->quoteItems->count()
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error("Unexpected error handling warranty calculation: " . $e->getMessage(), [
                'action' => $action,
                'data' => $data,
                'exception' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Reverse warranty calculation actions when status changes backwards
     * This method restores inventory and clears tracking fields
     * 
     * @param array $action
     * @param array $warrantyConfig
     * @param array $data
     * @return void
     */
    protected static function reverseWarrantyCalculation(array $action, array $warrantyConfig, array $data): void
    {
        try {
            if (!isset($data['entity'])) {
                Log::error("Entity not found for warranty reversal.");
                return;
            }

            $entity = $data['entity'];
            
            if (!$entity->quote || !$entity->quote->quoteItems) {
                Log::warning("No quote or quote items found for warranty reversal");
                return;
            }
            
            $itemsReversed = 0;
            $inventoryRestored = 0;
            $serialNumbersCleared = 0;
            
            // Process all quote items that have been processed before
            foreach ($entity->quote->quoteItems as $quoteItem) {
                // Only reverse if actions were previously processed
                if (!$quoteItem->warranty_actions_processed_at) {
                    continue;
                }
                
                // Restore inventory if it was deducted
                if ($quoteItem->inventory_deducted_at && $quoteItem->inventory_deducted_quantity > 0) {
                    $branchInventory = \App\Models\Admin\BranchInventory::where('inventory_item_id', $quoteItem->inventory_item_id)
                        ->where('business_branch_id', $quoteItem->business_branch_id)
                        ->first();
                    
                    if ($branchInventory) {
                        $previousStock = $branchInventory->in_order_quantity;
                        $branchInventory->in_order_quantity += $quoteItem->quantity;
                        $branchInventory->saveQuietly();
                        
                        Log::info("Branch inventory stock restored", [
                            'quote_item_id' => $quoteItem->id,
                            'branch_inventory_id' => $branchInventory->id,
                            'previous_stock' => $previousStock,
                            'new_stock' => $branchInventory->in_order_quantity
                        ]);
                    }
                }
                
                // Clear sell_at from serial numbers
                if ($quoteItem->sell_at_marked_at) {
                    $serialNumbers = $quoteItem->serial_numbers;
                    foreach ($serialNumbers as $serialNumber) {
                        if ($serialNumber->sell_at) {
                            $serialNumber->sell_at = null;
                            $serialNumber->saveQuietly();
                        }
                    }
                    
                    Log::info("Serial numbers sell_at cleared", [
                        'quote_item_id' => $quoteItem->id,
                    ]);
                }
                
                // Clear all tracking fields
                $quoteItem->warranty_actions_processed_at = null;
                $quoteItem->inventory_deducted_at = null;
                $quoteItem->sell_at_marked_at = null;
                // Note: We're keeping warranty_expiry as it's informational and may still be useful
                
                $quoteItem->saveQuietly();
                $itemsReversed++;
                
                Log::info("Warranty actions reversed for item", [
                    'quote_item_id' => $quoteItem->id,
                    'quote_item_name' => $quoteItem->name
                ]);
            }
            
            if ($itemsReversed > 0) {
                $description = "Warranty actions reversed for {$itemsReversed} item(s)";
                if ($serialNumbersCleared > 0) {
                    $description .= " | {$serialNumbersCleared} serial number(s) unmarked";
                }
                if ($inventoryRestored > 0) {
                    $description .= " | {$inventoryRestored} unit(s) restored to inventory";
                }
                
                Helper::Log($entity, 'log', [
                    "created_by" => auth()->user(),
                    "description" => $description
                ]);
                
                Log::info("Warranty reversal process completed", [
                    'entity_id' => $entity->id,
                    'items_reversed' => $itemsReversed,
                    'serial_numbers_cleared' => $serialNumbersCleared,
                    'inventory_restored' => $inventoryRestored
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error("Unexpected error reversing warranty calculation: " . $e->getMessage(), [
                'action' => $action,
                'data' => $data,
                'exception' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Handle clearing asset location when specific status is assigned
     * 
     * @param array $action
     * @param array $locationConfig
     * @param array $data
     * @return void
     */
    protected static function handleClearLocation(array $action, array $locationConfig, array $data): void
    {
        try {
            if (!isset($data['entity'])) {
                Log::error("Entity not found for location clearing.");
                return;
            }

            $entity = $data['entity'];     
            // Clear the location-related fields
            $entity->updateQuietly([
                'catalog_id' => null,
                'location_cleared_at' => now(),
            ]);
            
            Log::info("Asset location cleared from shop/business", [
                'entity_type' => get_class($entity),
                'entity_id' => $entity->id,
            ]);

            // Optionally log this action
            Helper::Log($entity, 'log', [
                "created_by" => auth()->user(),
                "description" => "Physical location cleared from shop/business inventory"
            ]);
            
        } catch (\Exception $e) {
            Log::error("Unexpected error handling location clearing: " . $e->getMessage(), [
                'action' => $action,
                'data' => $data,
                'exception' => $e->getTraceAsString()
            ]);
        }
    }
}
