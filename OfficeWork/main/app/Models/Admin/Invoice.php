<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\Api\CustomerQuoteItems;
use App\Models\Api\Status;
use App\Models\InvoiceQuoteItems;
use App\Models\Scopes\InvoiceScope;
use App\Traits\CurrentBranchScopeTrait;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method currentBranch()
 */
class Invoice extends Model
{

    use HasFactory, HasUuids, SoftDeletes;

    use TicketableTrait, CurrentBranchScopeTrait;

    protected $fillable = [
        'barcode_number',
        'invoice_amount',
        'payment_link',
        'status_id',
        'work_order_id',
        'sale_id',
        'business_branch_id',
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->where([
                ['business_branch_id', '=', request()->branch]
            ])->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "INV".$id;
            $model->business_branch_id = request()->branch;
            $model->barcode_number = Helper::generateBarcodeNumber($model);
            $model->update();
        });

    }


    /**
     * @return CustomerQuote|Builder|HasMany
     */
    public function quote_items(): Builder|HasMany|CustomerQuote
    {
        return $this->hasMany(InvoiceQuoteItems::class, 'invoice_id', 'id', '');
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
    public function work_order(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }


    /**
     * @return BelongsTo
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * @return BelongsTo
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

}
