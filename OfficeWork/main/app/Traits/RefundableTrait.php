<?php
namespace App\Traits;
use App\Models\Api\Balance;
use App\Models\Api\Refund;

trait  RefundableTrait {

    /**
     * @return mixed
     */
    public function refunds(): mixed
    {
        return $this->morphMany(Refund::class, 'refundable');
    }
}
