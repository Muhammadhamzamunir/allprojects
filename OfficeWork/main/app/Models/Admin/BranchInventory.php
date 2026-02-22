<?php

namespace App\Models\Admin;

use App\Enums\BusinessTaxTypesEnum;
use App\Http\Services\Database\TaxService;
use App\Models\Api\PricingGroup;
use App\Traits\BusinessBranchTrait;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property $min_quantity
 * @property $in_order_quantity
 * @property $in_stock_quantity
 * @property $inventory_id
 * @property $business_branch_id
 */
class BranchInventory extends Model
{
    use HasFactory, HasUuids, SoftDeletes, CurrentBranchScopeTrait;

    /**
     * @var string[]
     */
    protected $fillable = [
        'status',
        'location_type',
        'location_number',
        'in_transfer',
        'point',
        'level',
        'incoming',
        'outgoing',
        'in_stock_quantity',
        'in_order_quantity',
        'special_order_quantity',
        'purchase_order_quantity',
        'layaway_quantity',
        'pending_returns_quantity',
        'incoming_transfer_quantity',
        'outgoing_transfer_quantity',
        'inventory_item_id',
        'business_branch_id'
    ];

    /**
     * @var string
     */
    protected $table = 'branch_inventories';

    public function getInclusivePriceAttribute()
    {
        $price = $this->attributes['price'];
        if(BusinessTaxTypesEnum::INCLUSIVE->value === business_setting('tax_in_price')){
            $taxes = TaxService::query()->get(true, true);
            $inventory = $this->inventory_item->inventory;
            if($inventory->taxable && !$taxes->isEmpty()){
                return (calculateTax($price, $taxes,  $inventory->tax_class) + $price);
            }
        }
        return (float)$price;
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
    public function business_branch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class);
    }

    /**
     * @return HasMany
     */
    public function inventory_transfer(): HasMany
    {
        return $this->hasMany(InventoryTransfer::class, 'business_branch_id');
    }

    /**
     * @return HasMany
     */
    public function inventory_online_order(): HasMany
    {
        return $this->hasMany(InventoryOnlineOrder::class, 'branch_inventory_id');
    }


    public function pricing_groups(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                PricingGroup::class,
                'branch_inventory_pricing_group',
                'branch_inventory_id',
                'pricing_group_id'
            )
            ->withPivot(['price', 'inclusive_price', 'markup', 'margin'])
            ->withTimestamps();
    }
}
