<?php

namespace App\Models\Api;

use App\Facades\Helper;
use App\Traits\CurrentBranchScopeTrait;
use App\Traits\ReferenceableTrait;
use App\Traits\TransactionableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Expense extends Model
{
    use HasFactory, HasUuids;

    use TransactionableTrait, ReferenceableTrait, CurrentBranchScopeTrait;

    protected $fillable = [
        'date',
        'note',
        'total',
        'items',
        'reference_no',
        'payment_method',
        'client_id',
        'referenceable_id',
        'referenceable_type',
        'business_branch_id',
    ];

    /**
     * @return void
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->get()->last();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "EXP".$id;
            $model->business_branch_id = request()->branch;
        });
    }

    protected $casts = [
        'date' => 'datetime',
    ];

    /**
     * @return BelongsTo
     */
    public function client(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
    /**
     * @return MorphTo
     */
    public function expensable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return MorphTo
     */
    public function referenceable(): MorphTo
    {
        return $this->morphTo();
    }
}
