<?php

namespace App\Models\Api;

use App\Facades\Helper;
use App\Models\Admin\Inventory;
use App\Models\Admin\InventoryItem;
use App\Models\Admin\PurchaseOrder;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RMA extends Model
{
    use HasFactory, HasUuids;
    use CurrentBranchScopeTrait;

    protected $fillable = [
        'uid',
        'status',
        'qty',
        'reason',
        'refund_item_id',
        'inventory_item_id',
        'purchase_order_id',
        'business_branch_id'
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->currentBranch()->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "RMA" . $id;
            $model->business_branch_id = request()->branch;
        });
    }

    /**
     * @return BelongsTo
     */
    public function refundItem(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(RefundItem::class, 'refund_item_id');
    }

    /**
     * @return BelongsTo
     */
    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }

    /**
     * @return BelongsTo
     */
    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id');
    }
}
