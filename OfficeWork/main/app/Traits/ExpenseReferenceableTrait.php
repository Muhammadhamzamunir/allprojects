<?php
namespace App\Traits;
use App\Models\Api\Expense;

trait  ExpenseReferenceableTrait {

    /**
     * @return mixed
     */
    public function references(): mixed
    {
        return $this->morphMany(Expense::class, 'referenceable');
    }
}
