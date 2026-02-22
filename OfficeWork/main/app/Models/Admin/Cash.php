<?php

namespace App\Models\Admin;

use App\Traits\PaymentableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property $total_amount
 * @property $payment_amount
 * @property $balance_amount
 * @property $till
 */
class Cash extends Model
{
    use HasFactory, HasUuids;
    use PaymentableTrait;

    protected $fillable = ['payment_amount', 'till', 'max_cash'];
}
