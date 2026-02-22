<?php

namespace App\Models\Api;

use App\Models\EmployeeCommissionRule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommissionRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'metadata',
        'amount',
        'type',
        'commission_type',
        'cancel_when_deleted',
        'description',
    ];

    protected $casts = [
        'metadata' => 'json',
    ];

    /**
     * @return BelongsToMany
     */
    public function employees(): BelongsToMany
    {
        return $this->belongsToMany(EmployeeCommissionRule::class, 'employee_commission_rules');
    }
}
