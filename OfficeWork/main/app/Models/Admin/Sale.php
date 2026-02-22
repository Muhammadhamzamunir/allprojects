<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\Api\Status;
use App\Traits\CommissionableTrait;
use App\Traits\CurrentBranchScopeTrait;
use App\Traits\ReferenceableTrait;
use App\Traits\RefundableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    use CurrentBranchScopeTrait, CommissionableTrait, ReferenceableTrait, RefundableTrait;

    /**
     * @var string[]
     */
    protected $fillable = ['status_id', 'lead_id', 'business_branch_id'];

    protected $appends = [
            'billing'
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
            $model->uid = "SALE".$id;
            $model->update();
        });
    }

    /**
     * @return mixed
     */
    public function getBillingAttribute(): mixed
    {
        return $this->payments()->sum('payment_amount');
    }

    /**
     * @return BelongsTo
     */
    public function status(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * @return BelongsTo
     */
    public function lead(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Api\Lead::class);
    }

    /**
     * @return MorphOne
     */
    public function quote(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(Quote::class, 'quotable');
    }

    /**
     * @return HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function after_sale_actions()
    {
        return $this->hasMany(AfterSalesActions::class);
    }

}
