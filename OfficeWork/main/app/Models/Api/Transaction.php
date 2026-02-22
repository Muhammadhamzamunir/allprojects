<?php

namespace App\Models\Api;

use App\Facades\Helper;
use App\Models\Admin\Payment;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Transaction extends Model
{
    use HasFactory, HasUuids;
    use CurrentBranchScopeTrait;

    protected $fillable = [
      'income',
      'expense',
      'balance',
      'total',
      'metadata',
      'business_branch_id',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $prev_model = $model::currentBranch()->latest('created_at')->first();
            $previous_total = $prev_model->total ?? 0;
            $model->total = $previous_total + $model->income - $model->expense + $model->balance;
            $model->business_branch_id = request()->branch;
        });
    }

    /**
     * @return MorphTo
     */
    public function transactionable(): MorphTo
    {
        return $this->morphTo();
    }
}
