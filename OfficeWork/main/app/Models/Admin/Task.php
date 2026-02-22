<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory, HasUuids;

    /**
     * @var string
     */
    protected $table = 'tasks';
    protected $appends = ['status'];
    protected $casts = [
        'due_date' => 'datetime',
        'completed' => 'boolean',
    ];
    /**
     * @var string[]
     */
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'work_order_id',
        'assigned_by',
        'assigned_to',
        'completed',
        'business_branch_id'
    ];

    /**
     * @return void
     */
    public static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->business_branch_id = request()->branch;
        });
    }

    /**
     * @return string
     */
    public function getStatusAttribute(): string
    {
        if ($this->completed) {
            return 'completed';
        }

        $today = now()->startOfDay();

        if ($this->due_date < $today) {
            return 'overdue';
        } elseif ($this->due_date->toDateString() === $today->toDateString()) {
            return 'today';
        } elseif ($this->due_date > $today) {
            return 'upcoming';
        }

        return 'unknown';
    }

    /**
     * @return BelongsTo
     */
    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    /**
     * @return BelongsTo
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * @return BelongsTo
     */
    public function assignedTo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo
     */
    public function taskable()
    {
        return $this->morphTo();
    }

}
