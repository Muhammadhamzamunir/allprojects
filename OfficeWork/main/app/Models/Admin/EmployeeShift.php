<?php

namespace App\Models\Admin;

use App\Traits\CurrentBranchScopeTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeShift extends Model
{
    use HasFactory, HasUuids, CurrentBranchScopeTrait;

    protected $fillable = [
        'status',
        'clock_in',
        'clock_out',
        'break_start',
        'break_end',
        'user_id',
        'business_branch_id',
    ];


    protected $casts = [
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'break_start' => 'datetime',
        'break_end' => 'datetime',
    ];

    protected $appends = [
        'break_duration',
        'hours_worked',
        'decimal_hours_worked',
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return string
     */
    public function getBreakDurationAttribute(): string
    {
        $breakDurationInSeconds = $this->calculateBreakDuration();
        return gmdate('H:i:s', $breakDurationInSeconds);
    }

    /**
     * @return int
     */
    public function calculateBreakDuration(): int
    {
        if (!$this->break_start || !$this->break_end) {
            return 0;
        }

        $breakStart = Carbon::parse($this->break_start);
        $breakEnd = Carbon::parse($this->break_end);

        return $breakEnd->diffInSeconds($breakStart);
    }

    /**
     * @return string
     */
    public function getHoursWorkedAttribute(): string
    {
        if (!$this->clock_in || !$this->clock_out) {
            return "00:00:00";
        }

        $clockInTime = Carbon::parse($this->clock_in);
        $clockOutTime = Carbon::parse($this->clock_out);
        $totalDurationInSeconds = $clockOutTime->diffInSeconds($clockInTime);

        $breakDurationInSeconds = $this->calculateBreakDuration();

        $workedSeconds = $totalDurationInSeconds - $breakDurationInSeconds;

        return gmdate('H:i:s', $workedSeconds);
    }

    /**
     * @return float
     */
    public function getDecimalHoursWorkedAttribute(): float
    {
        if (!$this->clock_in || !$this->clock_out) {
            return 0.0;
        }

        $clockInTime = Carbon::parse($this->clock_in);
        $clockOutTime = Carbon::parse($this->clock_out);
        $totalDurationInSeconds = $clockOutTime->diffInSeconds($clockInTime);

        $breakDurationInSeconds = $this->calculateBreakDuration();
        $workedSeconds = $totalDurationInSeconds - $breakDurationInSeconds;

        $workedHours = $workedSeconds / 3600;

        return round($workedHours, 2);
    }
}
