<?php

namespace App\Models\Admin;

use App\Enums\SpecialOrderStatusEnum;
use App\Facades\Helper;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecialOrder extends Model
{
    use HasFactory;
    use CurrentBranchScopeTrait;

    /**
     * @var string[]
     */
    protected $fillable = [
        'status',
        'qty',
        'quote_item_id',
        'inventory_item_id',
        'purchase_order_item_id',
        'business_branch_id'
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->currentBranch()->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "SP".$id;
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


    /**
     * @return BelongsTo
     */
    public function purchase_order_item(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrderItem::class, 'purchase_order_item_id');
    }
}
