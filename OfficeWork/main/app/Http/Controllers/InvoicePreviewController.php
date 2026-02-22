<?php

namespace App\Http\Controllers;

use App\Facades\Helper;
use App\Http\Services\Api\CustomerQuoteService;
use App\Http\Services\Api\StatusService;
use App\Http\Services\Api\TemplateService;
use App\Models\Admin\CustomerQuote;
use App\Models\Admin\Invoice;
use App\Models\Admin\Quote;
use App\Models\Admin\QuoteItem;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InvoicePreviewController extends Controller
{

    /**
     * @param Request $request
     * @param string $key
     * @param string $id
     * @return View
     */
    public function preview(Request $request, string $key, string $id): View
    {

        $invoice = Invoice::query()->where('id', '=', $id)->firstOrFail();
        $workOrder = $invoice->work_order;

        $client = $workOrder->lead->client->clientable;
        $fault_item = $workOrder->faultItems->first();

        // Convert quote_data array to Quote model
        $quoteData = $invoice->quote_items->first()?->quote_data ?? [];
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
        $business = $tenant->business;

        $quoteTemplate = TemplateService::build()->where('type', '=', 'print')->whereJsonContains('metadata->entity_type', 'Invoice')->first();
        if (!$quoteTemplate || empty($quoteTemplate->html)) {
            return view('prints.invoice.preview', [
                'htmlPreview' => '<div class="text-red-600 text-center mt-10 text-lg font-semibold">Please create a template first.</div>',
                'invoice' => $invoice,
                'key' => $key,
            ]);
        }

        $htmlPreview = replaceVariables($quoteTemplate->html, $tenant, $workOrder,  $client, $fault_item, $quote, null, $invoice);

        return view('prints.invoice.preview', compact('htmlPreview', 'invoice', 'key'));
    }
}
