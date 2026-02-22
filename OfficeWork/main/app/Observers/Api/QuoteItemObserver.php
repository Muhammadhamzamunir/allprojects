<?php

namespace App\Observers\Api;

use App\Facades\Helper;
use App\Models\Admin\QuoteItem;
use App\Models\Admin\Sale;
use Illuminate\Support\Facades\Auth;

class QuoteItemObserver
{
    public function created(QuoteItem $quoteItem): void
    {
        $this->refreshQuote($quoteItem->quote);

        $quotable = $quoteItem->quote->quotable;
        if ($quotable instanceof Sale) {
            return;
        }

        Helper::Log($quotable, 'log', [
            "action" => "quote_item",
            "label" =>  $quoteItem->name,
            "created_by" => Auth::user(),
            'description' => 'added ' . ($quoteItem->category == 'miscellaneous' ? 'miscellaneous' : $quoteItem->type)
        ]);
    }

    public function updated(QuoteItem $quoteItem): void
    {
        $this->refreshQuote($quoteItem->quote);
    }

    public function deleted(QuoteItem $quoteItem): void
    {

    }

    /**
     * Handle the PricingGroup "restored" event.
     */
    public function restored(QuoteItem $quoteItem): void
    {
        //
    }

    /**
     * Handle the PricingGroup "force deleted" event.
     */
    public function forceDeleted(QuoteItem $quoteItem): void
    {
        //
    }

    /**
     * @param $quote
     * @return void
     */
    function refreshQuote($quote): void
    {
        $quote->load([
            'quoteItems.children',
        ]);

        $totals = $this->calculateQuoteTotals($quote->quoteItems->toArray(), business_setting('tax_in_price'), $type ?? null);

        $quote->update([
            'tax' => (float) $totals['tax'],
            'discount' => (float) $totals['discount'],
            'subtotal' => (float) $totals['subtotal'],
            'total' => (float) $totals['total'],
            'profit' => (float) $totals['profit'],
            'cost' => (float) $totals['cost'],
            'business_branch_id' => branch()->id
        ]);
    }

    /**
     *
     * @param array $quoteItems
     * @param string $taxInPrice
     * @param string|null $type
     * @param bool $costIsUnit
     * @return array
     */
    function calculateQuoteTotals(
        array   $quoteItems,
        string  $taxInPrice = 'exclusive',
        ?string $type = null,
        bool    $costIsUnit = true
    ): array
    {
        $subtotal = 0.0;
        $totalDiscount = 0.0;
        $totalTax = 0.0;
        $totalCost = 0.0;

        $accumulate = function ($item) use (&$subtotal, &$totalDiscount, &$totalTax, &$totalCost, &$accumulate, $costIsUnit) {
            // array|object getter
            $get = function ($src, $key, $default = null) {
                if (is_array($src)) {
                    return array_key_exists($key, $src) ? $src[$key] : $default;
                }
                if (is_object($src)) {
                    return property_exists($src, $key) ? $src->$key : $default;
                }
                return $default;
            };

            // optional 'deleted' skip
            if ((bool)$get($item, 'deleted', false)) {
                return;
            }

            // core monetary fields
            $subtotal += (float)$get($item, 'subtotal', 0.0);

            $discountData = $get($item, 'discount');
            $discountData = $discountData ?  json_decode($discountData) : null;
            $totalDiscount += (float)(
            is_array($discountData) ? ($discountData['discount_amount'] ?? 0.0)
                : (is_object($discountData) ? ($discountData->discount_amount ?? 0.0) : 0.0)
            );

            $taxData = $get($item, 'tax');
            $taxData = $taxData ?  json_decode($taxData) : null;
            $totalTax += (float)(
            is_array($taxData) ? ($taxData['tax_amount'] ?? 0.0)
                : (is_object($taxData) ? ($taxData->tax_amount ?? 0.0) : 0.0)
            );

            // cost from direct 'cost' field
            $cost = (float)$get($item, 'cost', 0.0);
            $qty = (float)$get($item, 'quantity', 1.0);
            $lineCost = $costIsUnit ? ($cost * ($qty ?: 1.0)) : $cost;
            $totalCost += $lineCost;

            // children recursion
            $children = $get($item, 'children', []);
            if (is_array($children) && !empty($children)) {
                foreach ($children as $child) {
                    $accumulate($child);
                }
            }
        };

        foreach ($quoteItems as $item) {
            $accumulate($item);
        }

        // total (add tax only if exclusive)
        $total = $subtotal;
        if ($taxInPrice === 'exclusive') {
            $total += $totalTax;
        }
        // profit before tax: (revenue - discount) - cost
        $profit = $subtotal - $totalCost;

        return [
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'discount' => number_format($totalDiscount, 2, '.', ''),
            'tax' => number_format($totalTax, 2, '.', ''),
            'cost' => number_format($totalCost, 2, '.', ''),
            'profit' => number_format($profit, 2, '.', ''),
            'total' => number_format($total, 2, '.', ''),
        ];
    }

}
