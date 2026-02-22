<?php
namespace App\Traits;
use App\Models\Api\Commission;

trait  CommissionableTrait {

    /**
     * @return mixed
     */
    public function commissions(): mixed
    {
        return $this->morphMany(Commission::class, 'commissionable');
    }
}
