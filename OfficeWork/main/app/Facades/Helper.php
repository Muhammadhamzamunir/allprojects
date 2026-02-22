<?php

namespace App\Facades;

use App\Events\StatusEvent;
use App\Http\Services\Api\PayrollService;
use App\Models\Admin\Log;
use App\Models\Admin\Sale;
use App\Models\Admin\Ticket;
use App\Models\Admin\WorkOrder;
use App\Models\Api\Transaction;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Log as FacadesLog;

class Helper extends Facade
{
    /**
     * @param $latest_model
     * @return int|string
     */
    public static function getUniqueId($latest_model): int|string
    {
        $id_number = (int)ltrim(preg_split("/(\d.*)/",  request()->type == "lead" ? $latest_model->lid : $latest_model->uid, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE)[1], '0') + 1;
        return match (strlen((string)$id_number)) {
            1 => "0{$id_number}",
            default => $id_number,
        };
    }

    /**
     * @param $modelInstance
     * @return int
     */
    public static function generateBarcodeNumber($modelInstance): int
    {
        $modelClass = get_class($modelInstance);

        do {
            $barcode = mt_rand(100000000000, 999999999999); // Generate a 12-digit random number
        } while ($modelClass::where('barcode_number', $barcode)->exists());

        return $barcode;
    }

    /**
     * Get the next available display_index based on status_id and branch_id.
     *
     * @param $model
     * @return int
     */
    public static function getNextDisplayIndex($model): int
    {
        $maxIndex = WorkOrder::where('status_id', $model->status_id)
            ->where('business_branch_id', $model->business_branch_id)
            ->max('display_index');

        return $maxIndex ? $maxIndex + 1 : 1;
    }

    /**
     * @param $time
     * @return string
     */
    public static function getTimeDiffbyHours($time): string
    {
        if ($time) {
            $differenceInSeconds = \Illuminate\Support\Carbon::now()->diffInSeconds($time);
            // Convert to hours and minutes
            $hours = intdiv($differenceInSeconds, 3600);
            $minutes = intdiv($differenceInSeconds % 3600, 60);

            // Format the difference
            $formattedDifference = sprintf('%02d:%02d', $hours, $minutes);
        } else {
            $formattedDifference = 'N/A'; // Or handle the null case as required
        }
        return $formattedDifference;
    }


    /**
     * @param $model
     * @param $status
     * @return void
     */
    public static function updatePhaseStatus($model, $status): void
    {
        $model->status = $status;
        $model->update();
    }

    public static function changeLastUpdated($model)
    {
        $model->updated_at = Carbon::now();
        $model->update();
    }


    /**
     * @param $model
     * @param $type
     * @param $metadata
     * @param $created_at
     * @return mixed
     */
    public static function Log($model, $type='log', $metadata, $created_at = null): mixed
    {
        $log = Log::create([
                'type' => $type,
                'metadata' => collect($metadata)->toJson(),
                'created_at' => Carbon::parse($created_at) ?? Carbon::now()
            ]);
        $model->logs()->save($log);
        return $log;
    }

    public static function Transaction($model, $income = 0, $expense = 0, $balance = 0, $metadata = null): void
    {
        $transaction = Transaction::create([
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
            'metadata' => collect($metadata)->toJson(),
        ]);
        $model->transactions()->save($transaction);
    }

    /**
     * @param $branch_inventory
     * @param $item
     * @return array
     */
    public static function getOrderStatusAndType($branch_inventory, $item): array
    {
        $order_status = 'pending';
        $order_type = '';
        $in_stock_qty = $branch_inventory->in_stock_quantity;
        $in_order_qty = $branch_inventory->in_order_quantity;
        $level = $branch_inventory->level;
        $needed_qty = ($level > $in_stock_qty) ? $level - $in_stock_qty : 0;
        $order_qty = $needed_qty;
        return [$order_status, $order_type, $in_stock_qty, $in_order_qty, $needed_qty,  $order_qty];
    }

    /**
     * @param $inventory_item
     * @return array
     */
    public static function quantityToOrder($inventory_item): array
    {
        $branch_inventory = $inventory_item?->branch_inventory->where('business_branch_id', app('branch')?->id)->first();
        $level = $branch_inventory?->level ?? 0;
        $in_stock_quantity = $branch_inventory->in_stock_quantity ?? 0;
        $needed = ($level > $in_stock_quantity) ? ($level - $in_stock_quantity) : 0;
        $special_orders = $inventory_item->special_order;
        $special_order_qty = $special_orders->sum('qty') ?? 0;
        $order_qty = $special_order_qty + $needed;
        return [$branch_inventory, $special_order_qty, $order_qty];
    }

    /**
     * @param $ticket
     * @return void
     */
    public static function broadcastTicketStatus($ticket): void
    {
        $substatus = $ticket->sub_status;
        event(new StatusEvent([
            'model' => 'Ticket',
            'id' => $ticket->id,
            'phase' => $ticket->sub_status,
            'status' => $ticket->$substatus->first()?->status
        ]));
    }

    public static function getTicketPaymentsInfo($model, $quote = null)
    {
        $payments = null;
        if($model instanceof Ticket){
            $quote = !is_null($quote) ? $quote : $model?->quote->first();
            $ticket_payments = $model?->payment()->get();
            $payments = $ticket_payments;
        }

        if($model instanceof Sale){
            $quote = !is_null($quote) ? $quote : $model?->quote;
            $payments = $model?->payment;
        }

        $payment_amount = $payments?->sum(function ($payment){
            return $payment->payment_amount;
        });

        $balance = $payments?->sum(function ($payment){
            return $payment->balance_amount;
        }) ?? 0.0;

        $deposit = $payments?->filter(function($payment){
            return $payment->billing_type === 'deposit' && !$payment->applied;
        })->last();
        $deposit_amount = isset($deposit) ? $deposit->payment_amount : 0.0;

        $total_quote_items = 0;
        if(isset($quote)){
            if ($payments->count() > 0){
                $balance = ((float)$quote->total + (float)$balance) - (float)$payment_amount;
            }else{
                $balance = $quote->total;
            }
            $total_quote_items = $quote->quoteItems->count();
        }else{
            $balance = -$payment_amount;
        }
        return [
            'total_quote_items' => $total_quote_items,
            'payments' => $payments,
            'payment_amount' => $payment_amount,
            'balance_amount' => $balance,
            'deposit' => $deposit,
            'deposit_amount' => $deposit_amount,
        ];
    }

    public static function getTicketDiscountTaxInfo($model, $quote = null)
    {
        if($model instanceof Ticket){
            $quote = !is_null($quote) ? $quote : $model?->quote->first();
        }

        if($model instanceof Sale){
            $quote = !is_null($quote) ? $quote : $model?->quote;
        }

        $structuredTaxes = [];
        $tax_total = 0.0;
        $discountArray = [];
        $discount = 0.0;
        if (!is_null($quote?->quoteItems)){
            foreach($quote?->quoteItems as  $item){
                if($item->discount != ""){
                    $parts = explode(" - $", $item->discount);
                    $key = trim(str_replace("Discount: ", "", strstr($parts[0], '@', true)));
                    $rate = trim(substr($parts[0], strpos($parts[0], "@") + 1));
                    $discount = $parts[1];
                    $discountArray = [
                        $key => [
                            "rate" => $rate,
                            "amount" => $discount
                        ]
                    ];
                }
                if($item->tax != ""){
                    $taxes = preg_split('/(?=Tax:)/', $item->tax, -1, PREG_SPLIT_NO_EMPTY);
                    foreach ($taxes as $tax) {
                        // Use regular expression to extract the name, rate, and tax
                        if (preg_match('/Tax: (\w+)@(\d+\.\d+)% - \$([\d\.]+)/', $tax, $matches)) {
                            $name = $matches[1];
                            $rate = $matches[2] . '%';
                            $taxAmount = (float)$matches[3];

                            // Check if the tax name already exists in the array
                            if (isset($structuredTaxes[$name])) {
                                // Add to the existing tax amount
                                $existingAmount = str_replace('$', '', $structuredTaxes[$name]['amount']); // Remove $ if present
                                $structuredTaxes[$name]['amount'] = ($existingAmount + $taxAmount);
                            } else {
                                // Initialize the tax name with rate and tax amount
                                $structuredTaxes[$name] = [
                                    'rate' => $rate,
                                    'amount' => $taxAmount
                                ];
                            }
                            $tax_total +=$taxAmount;
                        }
                    }
                }
            }
        }
        return [
            'discount' => $discount,
            'discount_types' => $discountArray,
            'tax' => $tax_total,
            'tax_types' => $structuredTaxes,
        ];
    }

    public function updateInvoice()
    {

    }

    public static function paymentMethod($payment)
    {
        switch ($payment->payment_method){
            case  'cash':
                return $payment->cash->first();
            case 'gift card':
                return $payment->credit_point->first();
            case 'credit / debit card':
                return $payment->card->first();
        }
    }


    /**
     * @param $model
     * @param $mapping
     * @param $user
     * @param $description
     * @return void
     */
    public static function applyCommission($model, $mapping = null, $user = null, string $description = 'Commission'): void
    {
        FacadesLog::info('=== applyCommission CALLED ===', [
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'mapping_id' => $mapping?->id,
            'user_id' => $user?->id,
        ]);

        $quoteItems = $model->quote->quoteItems;

        $allItemsHaveNullUser = $quoteItems->every(function ($item) {
            return is_null($item->user);
        });

        // @TODO Commission is not updating in database;
        if ($allItemsHaveNullUser) {
            $totalSubtotal = $model->quote->subtotal;
            $totalProfit = self::calculateQuoteItemsProfit($quoteItems);
            $itemCommission = self::processCommission($model, $mapping, $user, $description, $totalSubtotal, $totalProfit);
            collect($quoteItems)->each(function ($item) use ($itemCommission, $totalSubtotal) {
                $item->increment('commission', $itemCommission);
            });
            return;
        }

        collect($quoteItems)->each(function ($item) use ($model, $mapping, $user, $description) {
            $assignedUser = $item->user ?? $user;
            $itemProfit = self::calculateQuoteItemProfit($item);
            $itemCommission = self::processCommission($model, $mapping, $assignedUser, $description, $item->subtotal, $itemProfit);
            $item->update(['commission' => ($item->commission ?? 0) + $itemCommission]);
            $item->refresh();
        });

    }


    private static function processCommission($model, $mapping, $assignedUser, $description, $total, $profit = null)
    {
        FacadesLog::info('--- processCommission CALLED ---', [
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'mapping_id' => $mapping?->id,
            'assigned_user_id' => $assignedUser?->id,
            'description' => $description,
            'total' => $total,
            'profit' => $profit,
        ]);
        
        // Initialize default return values
        $commissionAmount = 0;

        if (!$assignedUser || $total == 0) {
            FacadesLog::warning('Commission skipped - no user or zero total', [
                'has_user' => !is_null($assignedUser),
                'total' => $total,
            ]);
            return $commissionAmount;
        }

        if (!$mapping) {
            FacadesLog::warning('Commission skipped - no mapping provided');
            return $commissionAmount;
        }

        FacadesLog::info('Searching for commission rule', [
            'event_name' => $mapping->event_name,
            'entity_type' => $mapping->entity_type,
            'status_name' => $mapping->inputs['status']['name'] ?? null,
        ]);

        $allowedCommission = $assignedUser->commissions_rules()
            ->whereJsonContains('metadata', [
                'event' => $mapping->event_name,
                'entity' => $mapping->entity_type,
            ])->whereRaw('JSON_UNQUOTE(JSON_EXTRACT(metadata, "$.status.name")) = ?', [$mapping->inputs['status']['name']])
            ->first();

        if (is_null($allowedCommission)) {
            FacadesLog::warning('No commission rule found', [
                'user_id' => $assignedUser->id,
                'event' => $mapping->event_name,
                'entity' => $mapping->entity_type,
                'status' => $mapping->inputs['status']['name'] ?? null,
            ]);
            return $commissionAmount;
        }

        FacadesLog::info('Commission rule found', [
            'commission_rule_id' => $allowedCommission->id,
        ]);

        $commissionAmount = calculateCommission($total, $allowedCommission, [
            'profit' => $profit,
        ]);

        if ($commissionAmount <= 0) {
            FacadesLog::info('Commission amount is zero or negative, skipping commission creation/update', [
                'calculated_amount' => $commissionAmount,
            ]);
            return 0;
        }

        FacadesLog::info('Commission calculated', [
            'amount' => $commissionAmount,
        ]);

        $prev_commission = $model->commissions()->where('employee_id', $assignedUser->id)->whereHas('payroll', function ($query) {
            return $query->where('status', 'unpaid');
        })->first();

        if (!is_null($prev_commission)) {
            FacadesLog::info('Previous unpaid commission found', [
                'commission_id' => $prev_commission->id,
                'prev_amount' => $prev_commission->amount,
                'new_amount' => $commissionAmount,
            ]);

            if ($prev_commission->amount == $commissionAmount) {
                FacadesLog::info('Commission amount unchanged');
                return $commissionAmount;
            }

            FacadesLog::info('Updating existing commission', [
                'commission_id' => $prev_commission->id,
            ]);

            $prev_commission->update([
                'amount' => $commissionAmount
            ]);

            $prev_commission->payroll->update([
                'amount' => $commissionAmount
            ]);

            FacadesLog::info('Commission updated successfully');
        } else {
            FacadesLog::info('Creating new commission record');

            $commission = $model->commissions()->create([
                'commission_rule_id' => $allowedCommission->id,
                'employee_id' => $assignedUser->id,
                'amount' => $commissionAmount,
            ]);

            FacadesLog::info('Commission created, creating payroll', [
                'commission_id' => $commission->id,
            ]);

            PayrollService::create([
                'amount' => $commissionAmount,
                'description' => $description,
                'employee_id' => $assignedUser->id,
                'commission_id' => $commission->id,
            ]);

            FacadesLog::info('Payroll created successfully');
        }

        FacadesLog::info('--- processCommission COMPLETED ---', [
            'commission_amount' => $commissionAmount,
        ]);

        return $commissionAmount;
    }


    private static function calculateQuoteItemsProfit($items): float
    {
        if (empty($items)) {
            return 0.0;
        }

        if ($items instanceof \Illuminate\Support\Collection) {
            return $items->sum(fn ($item) => self::calculateQuoteItemProfit($item));
        }

        $profit = 0.0;
        foreach ($items as $item) {
            $profit += self::calculateQuoteItemProfit($item);
        }

        return $profit;
    }


    private static function calculateQuoteItemProfit($item): float
    {
        if (!$item) {
            return 0.0;
        }

        $quantity = (float) ($item->quantity ?? 1);
        $quantity = $quantity === 0.0 ? 1.0 : $quantity;
        $cost = (float) ($item->cost ?? 0);
        $lineCost = $cost * $quantity;
        $profit = (float) ($item->subtotal ?? 0) - $lineCost;

        if (
            method_exists($item, 'relationLoaded')
            && $item->relationLoaded('children')
            && $item->children->isNotEmpty()
        ) {
            foreach ($item->children as $child) {
                $profit += self::calculateQuoteItemProfit($child);
            }
        }

        return $profit;
    }

}
