<?php
namespace App\Traits;
use App\Models\Admin\Ticket;
use App\Models\Api\Expense;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait  ExpensableableTrait {

    /**
     * @return mixed
     */
    public function expenses(): mixed
    {
        return $this->morphMany(Expense::class, 'expensable');
    }
}
