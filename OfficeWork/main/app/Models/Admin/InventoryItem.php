<?php

namespace App\Models\Admin;

use App\Facades\Helper;

use App\Models\Api\Refurbish;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InventoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_id',
        'image',
        'cost',
        'avg_cost',
        'upc',
        'ean',
        'sku',
        'manufacturer_sku'
    ];

    protected $table = 'inventory_items';

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->get()->last();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "ITE".$id;
            $model->update();
        });
    }

    /**
     * @return HasMany
     */
    public function branch_inventories(): HasMany
    {
        return $this->hasMany(BranchInventory::class);
    }

    /**
     * @return HasOne
     */
    public function branch_inventory(): HasOne
    {
        return $this->hasOne(BranchInventory::class);
    }

    /**
     * @return HasMany
     */
    public function quote_item(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    /**
     * @return HasMany
     */
    public function special_order(): HasMany
    {
        return $this->hasMany(SpecialOrder::class);
    }

    /**
     * @return HasMany
     */
    public function refurbishes(): HasMany
    {
        return $this->hasMany(Refurbish::class);
    }

    /**
     * @return BelongsTo
     */
    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

    /**
     * @return HasMany
     */
    public function serial_numbers(): HasMany
    {
        return $this->hasMany(InventorySerialNumber::class);
    }


    /**
     * @return HasMany
     */
    public function purchase_order_item(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }


    /**
     * @return HasMany
     */
    public function inventory_transfer_item(): HasMany
    {
        return $this->hasMany(InventoryTransferItems::class);
    }

    /**
     * @return HasMany
     */
    public function item_attributes(): HasMany
    {
        return $this->hasMany(InventoryItemAttribute::class);
    }
}
