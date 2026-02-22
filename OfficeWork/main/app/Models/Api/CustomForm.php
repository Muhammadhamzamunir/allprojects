<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'custom_form_name',
        'order_type_id',
        'dynamic_attributes',
        'business_branch_id',
    ];

    /**
     * @return BelongsTo
     */
    public function orderType(): BelongsTo
    {
        return $this->belongsTo(OrderType::class);
    }
}
