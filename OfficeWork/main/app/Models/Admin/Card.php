<?php

namespace App\Models\Admin;

use App\Traits\PaymentableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Card extends Model
{
    use HasFactory, HasUuids;
    use PaymentableTrait;

    protected $fillable = ['payment_amount'];
}
