<?php

namespace App\Models\Api;

use App\Models\Admin\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Commission extends Model
{
    use HasFactory;

    protected $fillable = [
          'amount',
          'employee_id',
          'commission_rule_id',
          'paid'
    ];

    /**
     * @return MorphTo
     */
    public function commissionable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * @return BelongsTo
     */
    public function commission_rule(): BelongsTo
    {
        return $this->belongsTo(CommissionRule::class, 'commission_rule_id');
    }

    public function payroll()
    {
        return $this->hasOne(Payroll::class);
    }
}
