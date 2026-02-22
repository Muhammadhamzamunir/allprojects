<?php

namespace App\Http\Services\Api;

use App\Facades\Helper;
use App\Http\Services\Database\InventoryItemService;
use App\Http\Services\Core\EventService;
use App\Http\Services\Vendor\S3Service;
use App\Models\Admin\CustomerQuote;
use App\Models\Admin\WorkOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HigherOrderWhenProxy;
use Illuminate\Support\Str;
use function Laravel\Prompts\select;

class CustomerQuoteService
{

    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return CustomerQuote::query();
    }

    /**
     * @param $data
     * @return Model|Builder
     */
    public static function create($data): \Illuminate\Database\Eloquent\Model|Builder
    {
        $quote = self::query()->create($data);
        return $quote->refresh();
    }

    /**
     * @param $data
     * @return array|Builder[]|Collection|HigherOrderWhenProxy[]
     */
    public static function get($data): Collection|array
    {
        return self::query()->when(!is_null(data_get($data, 'work_order_id')), function ($query) use ($data) {
            return $query->where('work_order_id', data_get($data, 'work_order_id'));
        })->get();
    }

    public static function getCustomerQuotesToDate(Request $request){
        return self::query()
        ->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        })->when(!empty(json_decode($request->input('branches'))), function ($query) use ($request) {
            $query->whereIn('business_branch_id', json_decode($request->input('branches'), true));
        })->get();
    }

    /**
     * @param $request
     * @param $workOrder
     * @return Builder|Model
     */
    public static function store($request, $workOrder): Model|Builder
    {
        $quote = self::query()->create([
                'status_id' => $request->status_id,
                'invoice_amount' => $request->payment,
                'work_order_id' => $workOrder->id,
            ]);
        return $quote->refresh();
    }

    /**
     * @param $request
     * @param $quote
     * @return void
     */
    public static function createPayment($request, $quote): void
    {
        $invoice = InvoiceService::build()->create([
            'status' => 'paid',
            'invoice_amount' => $quote->amount,
            'work_order_id' => $quote->work_order_id,
        ]);

        $payment = \App\Http\Services\Database\PaymentService::build()->createPayment(
            $request->merge([
                'payment_type' => 'Work Order',
                'billing_type' => 'charge',
                'payment_method' => 'cash',
                'action' => 'charge',
                'work_order_id' => $quote->work_order_id,
                'invoice_id' => $invoice->id,
                'quote' => $quote->quote,
                'inputValues' => [
                    "cash" => 0,
                    "account" => 0,
                    "creditCard" => 120.6,
                    "debitCard" => 0
                ],
                "till" => [
                    "1" => 0,
                    "2" => 0,
                    "5" => 0,
                    "10" => 0,
                    "20" => 0,
                    "50" => 0,
                    "100" => 0,
                    "C50" => 0,
                    "C25" => 0,
                    "C20" => 0,
                    "C10" => 0,
                    "C5" => 0,
                    "C1" => 0
                ],
                "changeDue" => 0,
                "payment" => $invoice->invoice_amount,
            ]),
            $customer->credit_account ?? null
        );


        Helper::Log($invoice->work_order,  'log',[
            "created_by" => Auth::user(),
            "description" => 'collected Payment $'. $payment->payment_amount
        ]);
    }

    /**
     * @param $data
     * @return mixed
     * @throws \Throwable
     */
    public static function save($data): mixed
    {
        DB::transaction(function () use ($data, &$customerQuote) {
            $status = StatusService::find('estimate');
            $customerQuote = self::query()->create([
                'status_id' => $status?->id,
                'work_order_id' => data_get($data, 'work_order_id'),
            ]);

            foreach (data_get($data, 'fault_items') as $fault_item){
                $quote = data_get($fault_item, 'quote', []);
                $customerQuote->quote_items()->create([
                    'fault_item_id' => data_get($fault_item, 'id'),
                    'quote_data' => $quote,
                ]);

                $customerQuote->amount += data_get($quote, 'total');
                $customerQuote->save();
            }
        });

        return $customerQuote->refresh();
    }

    public static function convert(WorkOrder $workOrder): WorkOrder
    {
        $workOrder->type = 'Workorder';
        $workOrder->saveQuietly();

        // Deduct branch inventory for the first fault item's quote items (now that it's no longer an Estimate)
        $firstFaultItem = $workOrder->faultItems()->first();
        $quote = $firstFaultItem?->quote;
        if ($quote) {
            foreach ($quote->nestedQuoteItems as $item) {
                // Only adjust inventory for product items with a valid inventory item and not special orders
                if ($item->category === 'product' && $item->inventory_item_id && !$item->special_order) {
                    $inventoryItem = InventoryItemService::query()->find($item->inventory_item_id);
                    $branchInventory = $inventoryItem?->branch_inventory;
                    if ($branchInventory) {
                        $branchInventory->in_stock_quantity -= (int) $item->quantity;
                        $branchInventory->in_order_quantity += (int) $item->quantity;
                        Helper::updatePhaseStatus($branchInventory, QuoteItemService::query()->getInventoryStatus($branchInventory));
                    }
                }
            }
        }

        Helper::Log($workOrder,  'log',[
            "created_by" => Auth::user(),
            'description' => 'converted to work order.'
        ]);

        return $workOrder->refresh();
    }

    /**
     * @param Request $request
     * @param CustomerQuote $quote
     * @return CustomerQuote
     */
    public static function update(Request $request, CustomerQuote $customer_quote): CustomerQuote
    {
        DB::transaction(function () use ($request, $customer_quote) {
            $customer_quote->update([
                'status_id' => $request->input('status_id'),
                'signature' => self::handleImage($request->input('signature'), $customer_quote),
            ]);
        });
        return $customer_quote->refresh();
    }

    /**
     * @param $file
     * @param $inventory
     * @return false|string|null
     */
    protected static function handleImage($file, $inventory = null): bool|string|null
    {
        if(is_null($file)){
            if(!is_null($inventory) && !is_null($inventory->signature)){
                self::removeFile(json_decode($inventory->signature));
            }
            return null;
        }

        if(!self::isBase64($file['content'])){
            return json_encode($file);
        }

        if(!is_null($inventory) &&!is_null($inventory->signature)){
            self::removeFile(json_decode($inventory->signature));
        }

        $fileData = $file['content'];
        $fileData = substr($fileData, strpos($fileData, ",") + 1);
        $decodedData = base64_decode($fileData);

        $tenantId = tenant()->id;
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = Str::uuid() . '.' . $extension;

        $env = app()->environment();
        $url = S3Service::uploadFile($decodedData, "{$env}/tenant_{$tenantId}/attachments/{$filename}");

        return json_encode([
            'name' => $file['name'],
            'type' => $file['type'],
            'size' => $file['size'],
            'content' => $url,
        ]);
    }

    /**
     * @param $imageData
     * @return void
     */
    protected static function removeFile($imageData): void
    {
        if (!empty($imageData->content)) {
            // Get the relative file path from the URL
            $urlPath = parse_url($imageData->content, PHP_URL_PATH);

            $relativePath = ltrim($urlPath, '/');

            // Delete the file from the S3 disk if it exists
            if (Storage::disk('s3')->exists($relativePath)) {
                Storage::disk('s3')->delete($relativePath);
            }
        }
    }

    /**
     * @param $string
     * @return bool
     */
    public static function isBase64($string): bool
    {
        // Strip out data URI schema if present (common with base64 encoded images)
        if (strpos($string, ';base64,') !== false) {
            $string = explode(';base64,', $string)[1];
        }

        // Remove all whitespace from the string to ensure accurate regex checking
        $string = preg_replace('/\s+/', '', $string);

        // Check if the string could be base64 encoded
        if (preg_match('/^[a-zA-Z0-9\/\+\=]+$/', $string)) {
            $decoded = base64_decode($string, true);
            // Check if decoding was successful
            if ($decoded !== false) {
                // Encoding and then decoding should match the original cleaned string
                return base64_encode($decoded) === $string;
            }
        }
        return false;
    }

}
