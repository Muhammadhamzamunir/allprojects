<?php

namespace App\Models\Admin;

use App\Traits\PaymentableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class CreditPoint extends Model
{
    use HasFactory, HasUuids;


    protected $fillable = ['payment_amount', 'max_points'];

    public function payment(): MorphToMany
    {
        return $this->morphToMany(Payment::class, 'paymentable', 'paymentable');
    }
}
