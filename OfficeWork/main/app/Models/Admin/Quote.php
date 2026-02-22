<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Quote extends Model
{
    use HasFactory, HasUuids, SoftDeletes;
    use TicketableTrait;
    /**
     * @var string[]
     */
    protected $fillable = [
        'need_attention',
        'tax',
        'discount',
        'subtotal',
        'total',
        'profit',
        'cost',
        'business_branch_id'
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->where('business_branch_id', '=', app('branch')->id ?? request()->branch)->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "QUO".$id;
            $model->update();
        });
    }

    /**
     * @return MorphTo
     */
    public function quotable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo
     */
    public function work_request(): BelongsTo
    {
        return $this->belongsTo(WorkRequest::class, 'work_request_id');
    }

    /**
     * @return BelongsTo
     */
    public function fault_item(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(FaultItem::class, 'fault_item_id');
    }

    /**
     * @return BelongsTo
     */
    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return HasMany
     */
    public function quoteItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
       return $this->hasMany(QuoteItem::class)->whereNull('parent_id');
    }

    public function nestedQuoteItems(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    /**
     * @return MorphToMany
     */
    public function notes(): MorphToMany
    {
        return $this->morphToMany(Note::class, 'notable', 'notable');
    }

    /**
     * @return MorphToMany
     */
    public function attachments(): MorphToMany
    {
        return $this->morphToMany(Attachment::class, 'attachmentables', 'attachmentables');
    }
}


