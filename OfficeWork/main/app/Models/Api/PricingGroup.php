<?php

namespace App\Models\Api;

use App\Models\Admin\BranchInventory;
use App\Models\Admin\BusinessBranch;
use App\Models\Admin\InventoryItem;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class PricingGroup extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name',
        'active',
        'type',
        'amount',
        'default',
        'business_branch_id'
    ];


    /**
     * @return BelongsTo
     */
    public function businessBranch(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class);
    }

    /**
     * @return HasMany
     */
    public function inventory_items(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function branchInventories(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                BranchInventory::class,
                'branch_inventory_pricing_group',
                'pricing_group_id',
                'branch_inventory_id'
            )
            ->withPivot(['price', 'inclusive_price', 'markup', 'margin'])
            ->withTimestamps();
    }
}
