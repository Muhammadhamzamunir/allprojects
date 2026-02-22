<?php

namespace App\Models\Api;

use App\Models\Admin\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BaseSalary extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'salary_type',
        'calculation_day',
        'base_salary',
        'allowed_overtime',
        'overtime_hourly_rate',
        'description',
        'employee_id',
    ];

    /**
     * @return BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
