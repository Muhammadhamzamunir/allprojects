<?php

namespace App\Models\Admin;

use App\Models\Api\GRNPurchaseOrderItems;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrderItem extends Model
{
    use HasFactory;
    protected $fillable = [
        'unit_cost',
        'total_cost',
        'retail_price',
        'order_qty',
        'received_qty',
        'total',
        'inventory_item_id',
        'purchase_order_id',
    ];

    /**
     * @return BelongsTo
     */
    public function inventory_item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    /**
     * @return BelongsTo
     */
    public function purchase_order(): BelongsTo
    {
     return $this->belongsTo(PurchaseOrder::class);
    }

    /**
     * @return HasMany
     */
    public function special_orders(): HasMany
    {
     return $this->hasMany(SpecialOrder::class);
    }
}
