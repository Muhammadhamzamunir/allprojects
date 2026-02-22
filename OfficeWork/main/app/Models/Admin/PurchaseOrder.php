<?php

namespace App\Models\Admin;

use App\Enums\PurchaseOrderStatusEnum;
use App\Facades\Helper;
use App\Models\Api\GRN;
use App\Models\Api\GRNPurchaseOrderItems;
use App\Traits\CurrentBranchScopeTrait;
use App\Traits\ExpenseReferenceableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class PurchaseOrder extends Model
{
    use HasFactory, HasUuids;
    use CurrentBranchScopeTrait, ExpenseReferenceableTrait;

    protected $fillable = [
        'uid',
        'status',
        'type',
        'reference_number',
        'due_date',
        'ordered_date',
        'receive_date',
        'tracking_number',
        'shipping_via',
        'ship_to',
        'subtotal',
        'shipping',
        'others',
        'total',
        'vendor_note',
        'created_by',
        'vendor_id',
        'business_branch_id',
        'payment_status'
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
            $model->uid = "PO".$id;
            $model->update();
        });
    }

    /**
     * @var string[]
     */
    protected $casts = [
        'due_date' => 'datetime',
        'ordered_date' => 'datetime',
        'receive_date' => 'datetime',
    ];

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
    public function purchase_order_item(): HasMany
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    /**
     * @return BelongsTo
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class , 'created_by');
    }

    /**
     * @return HasManyThrough
     */
    public function grnPurchaseOrderItems(): HasManyThrough
    {
        return $this->hasManyThrough(
            GRNPurchaseOrderItems::class,
            PurchaseOrderItem::class,
            'purchase_order_id',
            'purchase_order_item_id',
            'id',
            'id'
        );
    }

    /**
     * @return HasManyThrough
     */
    public function grns(): HasManyThrough
    {
        return $this->hasManyThrough(
            GRN::class,
            PurchaseOrderItem::class,
            'purchase_order_id',
            'id',
            'id',
            'id'
        );
    }

}
