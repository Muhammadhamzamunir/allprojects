<?php

namespace App\Http\Controllers;

use App\Facades\Helper;
use App\Http\Services\Api\CustomerQuoteService;
use App\Http\Services\Api\TemplateService;
use App\Http\Services\Api\StatusService;
use App\Http\Services\Vendor\S3Service;
use App\Models\Admin\CustomerQuote;
use App\Models\Admin\Quote;
use App\Models\Admin\QuoteItem;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class QuotePreviewController extends Controller
{
    /**
     * @param CustomerQuote $quote
     * @return View
     */
    public function preview(Request $request, string $key, string $id): View
    {
        $customerQuote = CustomerQuoteService::query()->where('id', '=', $id)->firstOrFail();
        $workOrder = $customerQuote->workOrder;
        $client = $workOrder->lead->client->clientable;
        $fault_item = $workOrder->faultItems->first();
        
        // Convert quote_data array to Quote model
        $quoteData = $customerQuote->quote_items->first()?->quote_data ?? [];
        $quote = Quote::make($quoteData);
        
        // Convert date fields to Carbon instances
        if (isset($quoteData['created_at']) && $quoteData['created_at']) {
            $quote->created_at = \Carbon\Carbon::parse($quoteData['created_at']);
        }
        if (isset($quoteData['updated_at']) && $quoteData['updated_at']) {
            $quote->updated_at = \Carbon\Carbon::parse($quoteData['updated_at']);
        }
        if (isset($quoteData['due_date']) && $quoteData['due_date']) {
            $quote->due_date = \Carbon\Carbon::parse($quoteData['due_date']);
        }
        
        // Convert items array to QuoteItem models and set as relation
        if (isset($quoteData['items']) || isset($quoteData['quote_items'])) {
            $quote->setRelation('quoteItems', collect($quoteData['items'] ?? $quoteData['quote_items'])->map(function ($item) {
                $quoteItem = QuoteItem::make($item);
                // Handle nested children items
                if (isset($item['children'])) {
                    $quoteItem->setRelation('children', collect($item['children'])->map(function ($child) {
                        return QuoteItem::make($child);
                    }));
                }
                return $quoteItem;
            }));
        }
        
        $tenant_attribute = $request->attributes->get('tenant');
        $tenant = Tenant::find($tenant_attribute->id);

        $quoteTemplate = TemplateService::build()->where('type', '=', 'print')->whereJsonContains('metadata->entity_type', 'Quote')->first();
        if (!$quoteTemplate || empty($quoteTemplate->html)) {
            return view('prints.quote.preview', [
                'htmlPreview' => '<div class="text-red-600 text-center mt-10 text-lg font-semibold">Please create a template first.</div>',
                'customerQuote' => $customerQuote,
                'key' => $key,
            ]);
        }

        $htmlPreview = replaceVariables($quoteTemplate->html, $tenant, $workOrder,  $client, $fault_item, $quote, $customerQuote);

        return view('prints.quote.preview', compact('htmlPreview', 'customerQuote', 'key'));
    }

    public function updateStatus(Request $request, CustomerQuote $quote){
        Helper::updatePhaseStatus($quote, $request->status);

        return redirect()->route('quote.preview', $quote);
    }

    /**
     * @param Request $request
     * @param string $key
     * @param string $id
     * @return RedirectResponse
     */
    public function approveOrRejectQuotes(Request $request, string $key, string $id): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'status_name' => 'required|string',
            'signature.name' => 'nullable|string',
            'signature.content' => 'nullable|string',
            'signature.size' => 'nullable|integer',
            'signature.type' => 'nullable|string',
        ]);

        DB::transaction(function() use ($request, &$customerQuote, $id) {

            $customerQuote = CustomerQuoteService::query()->where('id', '=', $id)->firstOrFail();

            $status = StatusService::build()->get()->firstWhere('name', strtolower($request->input('status_name')));

            if (!$status) {
                return back()->withErrors(['status_name' => 'Invalid status name provided.']);
            }
            $signatureData = $this->handleImage($request->input('signature'), $customerQuote);


            $customerQuote->status_id = $status->id;
            $customerQuote->signature = $signatureData;
            $customerQuote->save();

            $workorder = $customerQuote->workOrder;
            $workorder->status_id = $status->id;
            $workorder->saveQuietly();


            if ($workorder->wasChanged(['status_id'])) {
                Helper::Log($workorder,  'log',[
                    "action" => "status",
                    "label" => ucwords($status->name),
                    "color" => ucwords($status->status_group->color),
                    "created_by" => $workorder->lead->client->clientable->id,
                    "description" => 'changed status Quote '. $customerQuote->uid
                ]);
            }
        });

        return redirect()->route('quote.preview', [
            'key' => $key,
            'quote' => $customerQuote->id,
        ]);

    }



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

        $tenantId = request()->attributes->get('tenant')->id;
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

//                $filePath = public_path($urlPath);
//
//                if (File::exists($filePath)) {
//                    File::delete($filePath);
//                }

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
