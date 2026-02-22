<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Traits\CurrentBranchScopeTrait;
use App\Traits\PreventsModelEvents;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

/**
 * @property $checkin_type
 * @property $location_type
 * @property $location_number
 * @property $work_request_id
 * @property $business_branch_id
 */
class Checkin extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    use TicketableTrait, CurrentBranchScopeTrait;
    /**
     * @var string[]
     */
    protected $fillable = ['checkin_type', 'checkin_only', 'status', 'timer', 'timer_status', 'note', 'technician_id', 'location_type', 'location_number', 'business_branch_id'];

    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->currentBranch()->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "CHK".$id;
            $model->business_branch_id = app('branch')->id;
            $model->update();
        });

        static::deleting(function ($model){
            isset($model->work_request->quote) ? $model->work_request->quote->delete(): '';
            isset($model->notes) ? $model->notes->each(function ($instance){
                $instance->delete();
            }) : '';
            isset($model->attachments) ? $model->attachments->each(function ($instance){
                $instance->delete();
            }) : '';
        });
    }

    protected $appends = ['in_service'];

    public function getInServiceAttribute(): string
    {
        return  Carbon::parse($this->created_at)->diffForHumans(Carbon::now(),  \Carbon\CarbonInterface::DIFF_ABSOLUTE);
    }

    /**
     * @return MorphToMany
     */
    public function notes(): MorphToMany
    {
        return $this->morphToMany(Note::class, 'notable', 'notable');
    }

    /**
     * @return MorphToMany
     */
    public function attachments(): MorphToMany
    {
        return $this->morphToMany(Attachment::class, 'attachmentables', 'attachmentables');
    }

    /**
     * @return BelongsTo
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}
