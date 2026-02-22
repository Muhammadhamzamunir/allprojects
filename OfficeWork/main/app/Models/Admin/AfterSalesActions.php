<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AfterSalesActions extends Model
{
    use HasFactory, CurrentBranchScopeTrait;

    protected $fillable = [
        'type',
        'quantity',
        'reason',
        'other_reason',
        'inventory_serial_numbers',
        'sale_id',
        'quote_item_id',
        'business_branch_id'
    ];

    protected $casts = [
        'inventory_serial_numbers' => 'json'
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->business_branch_id = app('branch')->id;
            $model->update();
        });
    }

    /**
     * @return BelongsTo
     */
    public function quote_item(): BelongsTo
    {
        return $this->belongsTo(QuoteItem::class);
    }

    /**
     * @return BelongsTo
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }
}
