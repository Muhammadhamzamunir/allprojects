<?php
namespace App\Traits;
use App\Models\Admin\Ticket;
use App\Models\Api\Expense;
use App\Models\Api\Transaction;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait  TransactionableTrait {

    /**
     * @return mixed
     */
    public function transactions(): mixed
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }
}
