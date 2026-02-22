<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Refund extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'subtotal',
        'discount',
        'tax',
        'total',
        'refundable_id',
        'refundable_type',
        'created_by',
    ];

    /**
     * @return MorphTo
     */
    public function refundable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo();
    }


    public function refundItems(): HasMany
    {
        return $this->hasMany(RefundItem::class);
    }
}
