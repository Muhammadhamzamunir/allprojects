<?php
namespace App\Traits;
use App\Models\Api\Balance;
use App\Models\Api\Expense;

trait  ReferenceableTrait {

    /**
     * @return mixed
     */
    public function references(): mixed
    {
        return $this->morphMany(Balance::class, 'referenceable', 'referenceable_type', 'referenceable_id');
    }
}
