<?php

namespace App\Models\Api;

use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Balance extends Model
{
    use HasFactory;
    use CurrentBranchScopeTrait;

    protected $fillable = [
        'amount',
        'paid',
        'referenceable_id',
        'referenceable_type',
        'business_branch_id',
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            $model->business_branch_id = request()->branch;
        });
    }

    /**
     * @return MorphTo
     */
    public function balanceable(): MorphTo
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
