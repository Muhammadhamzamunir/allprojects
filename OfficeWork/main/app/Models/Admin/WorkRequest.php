<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Models\Shared\HistoryAwareTrait;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Ratchet\App;

/**
 * @property $status
 * @property $item_description
 * @property $item_serial
 * @property $item_warranty
 * @property $detailed_problem
 * @property $assessment_required
 * @property $quotes
 * @property $charge_type
 * @property $charges
 * @property $pre_approval
 * @property $schedule_type
 * @property $appointment_type
 * @property $location
 * @property $scheduled_date
 * @property $add_to_member_calendar
 */
class WorkRequest extends Model
{
    use HasFactory, HasUuids, HistoryAwareTrait, SoftDeletes;

    use TicketableTrait;

    /**
     * @var string[]
     */
    protected $fillable = [
        'status',
        'source',
        'note',
        'schedule_type',
        'schedule_type',
        'appointment_id',
        'business_branch_id'
    ];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->where([
                ['business_branch_id', '=',  (isset(request()->business_branch_id) ? request()->business_branch_id: app('branch')->id)],
            ])->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "R".$id;
            $model->update();
        });


        static::updated(function ($model){
            if($model->isDirty('status')){
                if($model->status == 'scheduled'){
                    Helper::Log($model->ticket->first(), 'Request Scheduled', 'success', '<b>'.Auth::user()->full_name.'</b> scheduled Request', 'calendar-check');
                }
            }
        });


    }

    /**
     * @return BelongsTo
     */
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class, 'appointment_id');
    }

    /**
     * @return BelongsTo
     */
    public function business_branch(): BelongsTo
    {
        return $this->belongsTo(BusinessBranch::class, 'business_branch_id');
    }

    /**
     * @return MorphMany
     */
    public function logs(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(Log::class, 'loggable');
    }
}
