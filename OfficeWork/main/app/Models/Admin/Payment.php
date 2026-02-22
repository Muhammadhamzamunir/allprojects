<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\Api\Client;
use App\Models\Api\Paymentable;
use App\Models\Api\PaymentMethod;
use App\Traits\TicketableTrait;
use App\Traits\TransactionableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * @property $type
 * @property $status
 */
class Payment extends Model
{
    use HasFactory, HasUuids;

    use TicketableTrait, TransactionableTrait, currentBranchScopeTrait;

    protected $fillable = [
        'uid',
        'barcode_number',
        'status',
        'applied',
        'total_amount',
        'billing_type',
        'payment_amount',
        'payment_method',
        'balance_amount',
        'deposit_amount',
        'sale_id',
        'work_order_id',
        'invoice_id',
        'quote_id',
        'client_id',
        'transaction_register_id',
        'business_branch_id'
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->where([
                ['business_branch_id', '=', request()->branch]
            ])->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "TR".$id;
            $model->business_branch_id = request()->branch;
            $model->barcode_number = Helper::generateBarcodeNumber($model);
            $model->update();
        });

    }

    /**
     * @return BelongsTo
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * @return BelongsToMany
     */
    public function payment_methods(): BelongsToMany
    {
        return $this->belongsToMany(
            PaymentMethod::class,
            'payment_payment_methods',
            'payment_id',
            'payment_method_id'
        )->withPivot('metadata')->withTimestamps();
    }

    /**
     * @return BelongsTo
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return MorphTo
     */
    public function payment_method(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'payment_method_type', 'payment_method_id');
    }

    /**
     * @return BelongsTo
     */
    public function business_branch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class);
    }

    /**
     * @return BelongsTo
     */
    public function transactionRegisterHistories(): BelongsTo
    {
        return $this->belongsTo(TransactionRegisterHistory::class);
    }


    /**
     * @return BelongsTo
     */
    public function transactionRegister(): BelongsTo
    {
        return $this->belongsTo(TransactionRegister::class, 'transaction_register_id');
    }

    /**
     * @return BelongsTo
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    /**
     * @return BelongsTo
     */
    public function work_order(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }
}
