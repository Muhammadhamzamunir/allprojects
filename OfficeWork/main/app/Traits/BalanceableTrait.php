<?php
namespace App\Traits;
use App\Models\Api\Balance;
use App\Models\Api\Expense;

trait  BalanceableTrait {

    /**
     * @return mixed
     */
    public function balances(): mixed
    {
        return $this->morphMany(Balance::class, 'balanceable');
    }
}
