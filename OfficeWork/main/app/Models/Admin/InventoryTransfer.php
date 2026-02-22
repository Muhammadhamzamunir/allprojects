<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryTransfer extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * @var string[]
     */
    protected $fillable = [
        'uid',
        'status',
        'reference_number',
        'due_date',
        'ordered_date',
        'tracking_number',
        'shipping_via',
        'notes',
        'sending_shop',
        'receiving_shop',
        'created_by',
        'business_branch_id'
    ];

    /**
     * @var string[]
     */
    protected $dates = ['created_at', 'updated_at'];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "TR".$id;
            $model->update();
        });
    }

    /**
     * @return BelongsTo
     */
    public function from(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class, 'sending_shop');
    }

    /**
     * @return BelongsTo
     */
    public function to(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class, 'receiving_shop');
    }

    /**
     * @return BelongsTo
     */
    public function business_branch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class, 'business_branch_id');
    }

    /**
     * @return HasMany
     */
    public function inventory_transfer_item(): HasMany
    {
        return $this->hasMany(InventoryTransferItems::class);
    }

    /**
     * @return BelongsTo
     */
    public function created_by(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
