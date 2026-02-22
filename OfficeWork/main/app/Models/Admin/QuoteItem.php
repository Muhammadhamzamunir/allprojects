<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\Api\PricingGroup;
use App\Models\Api\RefundItem;
use App\Models\Api\Refurbish;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class QuoteItem extends Model
{
    use HasFactory, HasUuids, CurrentBranchScopeTrait;

    /**
     * @var string[]
     */
    protected $fillable = [
        'name',
        'category',
        'type',
        'quantity',
        'needed_quantity',
        'reserved_quantity',
        'price',
        'discount_name',
        'discount',
        'discount_amount',
        'tax_class',
        'tax',
        'tax_amount',
        'subtotal',
        'paid',
        'cost',
        'commission',
        'note',
        'warranty_expiry',
        'warranty_actions_processed_at',
        'inventory_deducted_at',
        'sell_at_marked_at',
        'quote_id',
        'parent_id',
        'pricing_group_id',
        'inventory_item_id',
        'user_id',
        'business_branch_id'
    ];

    /**
     * @var string[]
     */
    protected $appends = [
        'is_warranty_enabled',
        'warranty'
    ];

    /**
     * @return bool
     */
    public function getIsWarrantyEnabledAttribute(): bool
    {
        $inventory = $this->inventory_item?->inventory;

        if (!$inventory || !$inventory->warranty) {
            return false;
        }

        $warranty = is_array($inventory->warranty)
            ? $inventory->warranty
            : json_decode($inventory->warranty, true);

        return is_array($warranty)
            && isset($warranty['value'])
            && $warranty['value'] > 0;
    }

    /**
     * @return array|null
     */
    public function getWarrantyAttribute(): ?array
    {
        $inventory = $this->inventory_item?->inventory;

        if (!$inventory || !$inventory->warranty) {
            return null;
        }

        $warranty = is_array($inventory->warranty)
            ? $inventory->warranty
            : json_decode($inventory->warranty, true);

        return is_array($warranty) ? $warranty : null;
    }

    public function refund_item()
    {
        return $this->hasOne(RefundItem::class);
    }

    /**
     * @return QuoteItem|Builder|HasMany
     */
    public function children(): Builder|HasMany|QuoteItem
    {
        return $this->hasMany(QuoteItem::class, 'parent_id');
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
    public function pricing_group(): BelongsTo
    {
        return $this->belongsTo(PricingGroup::class, 'pricing_group_id');
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    /**
     * @return BelongsTo
     */
    public function quote(): BelongsTo
    {
       return $this->belongsTo(Quote::class);
    }

    /**
     * @return HasOne
     */
    public function special_order(): HasOne
    {
        return $this->hasOne(SpecialOrder::class);
    }

    /**
     * @return HasOne
     */
    public function refurbish(): HasOne
    {
        return $this->hasOne(Refurbish::class);
    }

    /**
     * @return HasMany
     */
    public function serial_numbers(): HasMany
    {
        return $this->hasMany(InventorySerialNumber::class);
    }


    public function serial_numbers_with_trashed()
    {
        return $this->belongsToMany(InventorySerialNumber::class)->withTrashed();
    }

    /**
     * @return HasOne
     */
    public function miscellaneous_item(): HasOne
    {
        return $this->hasOne(MiscellaneousItem::class);
    }

    /**
     * @return HasMany
     */
    public function after_sale_actions(): HasMany
    {
        return $this->hasMany(AfterSalesActions::class);
    }
}
