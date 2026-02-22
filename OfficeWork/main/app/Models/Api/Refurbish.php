<?php

namespace App\Models\Api;

use App\Facades\Helper;
use App\Models\Admin\InventoryItem;
use App\Models\Admin\QuoteItem;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refurbish extends Model
{
    use HasFactory, CurrentBranchScopeTrait;

    protected $fillable = [
        'status',
        'prev_cost',
        'cost',
        'quote_item_id',
        'inventory_item_id',
        'business_branch_id'
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->where('business_branch_id', '=', app('branch')->id ?? request()->branch)->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "REFURB".$id;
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
    public function inventory_item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }
}
