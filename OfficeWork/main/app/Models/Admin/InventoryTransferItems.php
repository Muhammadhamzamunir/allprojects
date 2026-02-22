<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryTransferItems extends Model
{
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        'order_qty',
        'transit_qty',
        'send_qty',
        'received_qty',
        'inventory_item_id',
        'inventory_transfer_id',
    ];

    /**
     * @return BelongsTo
     */
    public function inventory_item(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function inventory_transfer()
    {
        return $this->belongsTo(InventoryTransfer::class);
    }
}
