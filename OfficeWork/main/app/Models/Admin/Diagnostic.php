<?php

namespace App\Models\Admin;

use App\Facades\Helper;
use App\Traits\PreventsModelEvents;
use App\Traits\TicketableTrait;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Diagnostic extends Model
{
    use HasFactory, HasUuids;

    use TicketableTrait;

    protected $table = 'diagnostics';

    /**
     * @var string[]
     */
    protected $fillable = ['status', 'checklist',  'timer_status', 'note', 'require_quote', 'priority', 'business_branch_id'];



    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->where('business_branch_id', '=', app('branch')->id)->latest()->first();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "ASSESS".$id;
            $model->update();
        });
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
    public function work_request(): BelongsTo
    {
        return $this->belongsTo(WorkRequest::class, 'work_request_id');
    }

    /**
     * @return MorphOne
     */
    public function quote(): \Illuminate\Database\Eloquent\Relations\MorphOne
    {
        return $this->morphOne(Quote::class, 'quotable');
    }

    /**
     * @return BelongsTo
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

}
