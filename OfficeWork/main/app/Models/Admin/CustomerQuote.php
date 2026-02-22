<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\Api\CustomerQuoteItems;
use App\Models\Api\Status;
use App\Traits\CurrentBranchScopeTrait;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class CustomerQuote extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    use TicketableTrait, CurrentBranchScopeTrait;

    /**
     * @var string[]
     */
    protected $fillable = [
        'status_id',
        'barcode_number',
        'signature',
        'amount',
        'work_order_id',
        'business_branch_id'
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = static::query()
                ->where('business_branch_id', branch()->id)
                ->orderByDesc('created_at')
                ->limit(1)
                ->first();

            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "Q".$id;
            $model->business_branch_id = request()->branch;
            $model->barcode_number = Helper::generateBarcodeNumber($model);
        });
    }



    /**
     * @return CustomerQuote|Builder|HasMany
     */
    public function quote_items(): Builder|HasMany|CustomerQuote
    {
        return $this->hasMany(CustomerQuoteItems::class, 'customer_quote_id', 'id', '');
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
    public function business_branch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class, 'business_branch_id');
    }

    /**
     * @return BelongsTo
     */
    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }
}
