<?php

namespace App\Models\Api;

use App\Models\Admin\User;
use App\Traits\CurrentBranchScopeTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrderTimer extends Model
{
    use HasFactory, CurrentBranchScopeTrait;

    /**
     * @var string[]
     */
    protected $fillable = [
        'start_time',
        'end_time',
        'hours_worked',
        'user_id',
        'work_order_id',
        'business_branch_id',
    ];

    /**
     * @var string[]
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
