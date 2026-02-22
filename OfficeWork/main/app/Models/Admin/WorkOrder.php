<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\Api\Lead;
use App\Models\Api\OrderType;
use App\Models\Api\Status;
use App\Models\Api\WorkOrderTimer;
use App\Traits\AttachmentableTrait;
use App\Traits\BalanceableTrait;
use App\Traits\CommissionableTrait;
use App\Traits\CurrentBranchScopeTrait;
use App\Traits\LoggableTrait;
use App\Traits\NoteableTrait;
use App\Traits\QuotableTrait;
use App\Traits\ReferenceableTrait;
use App\Traits\RefundableTrait;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @method currentBranch()
 */
class WorkOrder extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    use CurrentBranchScopeTrait, QuotableTrait, BalanceableTrait, ReferenceableTrait, RefundableTrait, LoggableTrait, AttachmentableTrait,  NoteableTrait;

    /**
     * @var string[]
     */
    protected $fillable = [
        'type',
        'barcode_number',
        'due_date',
        'priority',
        'dynamic_attributes',
        'lead_id',
        'customer_id',
        'order_type_id',
        'fault_item_id',  //@TODO remove this
        'delivery_id',
        'display_index',
        'business_branch_id'
    ];

    protected $casts = [
        'due_date' => 'datetime',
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
            $model->uid = request()->type === 'Estimate' ? "EST" . $id : "WO" . $id;
            $model->barcode_number = Helper::generateBarcodeNumber($model);
            $model->display_index = Helper::getNextDisplayIndex($model);
        });
    }

    /**
     * @param $value
     * @return null
     */
    public function getScheduleDateAttribute($value)
    {
        if (!$value) {
            return null;
        }

        return Carbon::parse($value)->inUserTimezone();
    }

    /**
     * @return BelongsTo
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    /**
     * @return BelongsTo
     */
    public function orderType(): BelongsTo
    {
        return $this->belongsTo(OrderType::class);
    }

    /**
     * @return BelongsTo
     */
    public function faultItem(): BelongsTo
    {
        return $this->belongsTo(FaultItem::class);
    }

    /**
     * @return WorkOrder|Builder|HasMany
     */
    public function faultItems(): Builder|HasMany|WorkOrder
    {
        return $this->hasMany(FaultItem::class, 'work_order_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class);
    }

    /**
     * @return HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return HasMany
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /**
     * @return HasMany
     */
    public function estimates(): HasMany
    {
        return $this->hasMany(CustomerQuote::class);
    }

    /**
     * @return BelongsTo
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
    /**
     * @return HasMany
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'work_order_id');
    }
}
