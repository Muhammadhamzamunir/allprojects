<?php

namespace App\Http\Services\Database;

use App\Enums\InventoryStatusEnum;
use App\Models\Admin\Billing;
use App\Models\Admin\Quote;
use App\Models\Admin\QuoteItem;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class BillingService
{
    /**
     * @return Billing
     */
    public static function query(): Billing
    {
        return new Billing();
    }

    /**
     * @return BillingService
     */
    public static function build(): BillingService
    {
        return new self();
    }


    public function updateOrCreate($billing): mixed
    {
        $billing = $this->query()->updateOrCreate(['id' => $billing->id],[
            'total_tax' => (float) $quote->total_tax,
            'global_tax' => json_encode($quote->global_tax),
            'global_tax_amount' => (float)$quote->global_tax_amount,
            'total_discount' => (float) $quote->total_discount,
            'global_discount_amount' => (float) $quote->global_discount_amount,
            'global_discount' => json_encode($quote->global_discount),
            'subtotal' => (float) $quote->subtotal,
            'total' => (float) $quote->total,
            'business_branch_id' => app('branch')->id
        ]);
        return $billing->refresh();
    }
}
