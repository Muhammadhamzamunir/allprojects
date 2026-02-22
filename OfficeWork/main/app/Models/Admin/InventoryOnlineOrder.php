<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryOnlineOrder extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['status', 'order_qty', 'store_name', 'weblink', 'tracking_number', 'receipt_number', 'notes', 'branch_inventory_id'];

    public function branch_inventory(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(BranchInventory::class, 'branch_inventory_id');
    }
}
