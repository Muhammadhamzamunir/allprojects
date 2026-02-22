<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryItemAttribute extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'value', 'inventory_item_id'];

    protected $table = 'item_attributes';

    /**
     * @return BelongsTo
     */
    public function inventory_item(): BelongsTo
    {
       return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }
}
