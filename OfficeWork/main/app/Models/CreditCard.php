<?php

namespace App\Models;

use App\Traits\PaymentableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditCard extends Model
{
    use HasFactory, HasUuids;
    use PaymentableTrait;

    protected $fillable = ['payment_amount'];
}
