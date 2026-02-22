<?php
namespace App\Traits;
use App\Models\Admin\Payment;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait  PaymentableTrait {
    /**
     * @return MorphToMany
     */
    public function payment(): MorphToMany
    {
        return $this->morphToMany(Payment::class, 'paymentable', 'paymentable');
    }
}
