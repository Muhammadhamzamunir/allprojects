<?php

namespace App\Models\Api;

use App\Models\Admin\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeSchedule extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'is_working_day',
        'leave_type',
        'reason',
        'date',
        'total_hours',
        'employee_id',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    /**
     * @return BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scheduleShifts(): HasMany
    {
        return $this->hasMany(EmployeeScheduleShift::class);
    }
}
