<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeScheduleShift extends Model
{
    use HasFactory;

    protected $fillable = ['start_time', 'end_time', 'employee_schedule_id'];

    /**
     * @return BelongsTo
     */
    public function employeeSchedule(): BelongsTo
    {
        return $this->belongsTo(EmployeeSchedule::class);
    }
}
