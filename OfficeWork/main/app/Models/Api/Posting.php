<?php

namespace App\Models\Api;

use App\Facades\Helper;
use App\Models\Admin\Vendor;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posting extends Model
{
    use HasFactory, HasUuids;
    use CurrentBranchScopeTrait;

    protected $fillable = [
        'vendor_id',
        'grn_id',
        'reference_no',
        'date',
        'note',
        'subtotal',
        'shipping',
        'other',
        'total',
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
            $model->uid = "POST".$id;
            $model->business_branch_id = request()->branch;
            $model->update();
        });
    }

    /**
     * @return BelongsTo
     */
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    /**
     * @return HasMany
     */
    public function postingInventoryItems(): HasMany
    {
        return $this->hasMany(PostingInventoryItem::class);
    }

}
