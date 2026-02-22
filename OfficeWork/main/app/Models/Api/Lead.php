<?php

namespace App\Models\Api;

use App\Facades\Helper;
use App\Models\Admin\Customer;
use App\Models\Admin\User;
use App\Traits\CurrentBranchScopeTrait;
use App\Models\Admin\WorkOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Lead extends Model
{
    use HasFactory;
    use CurrentBranchScopeTrait;

    protected $fillable = [
        'source',
        'lead_comment',
        'dynamic_attributes',
        'status_id',
        'type',
        'schedule_date',
        'duration',
        'note',
        'fault_item_id',
        'client_id',
        'employee_id',
        'business_branch_id',
        'location',
        'order_type_id',
        'booking_type'
    ];


    /**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $latest_model = $model->get()->last();
            $id = isset($latest_model) ? Helper::getUniqueId($latest_model) : '01';
            $model->uid = "LD".$id;
            $model->business_branch_id = request()->branch;
        });
    }


    /**
     * @param $value
     * @return void
     */
    public function setScheduleDateAttribute($value): void
    {
        if ($value) {
            try {
                $date = Carbon::parse($value);
                $this->attributes['schedule_date'] = $date->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $this->attributes['schedule_date'] = null;
            }
        } else {
            $this->attributes['schedule_date'] = null;
        }
    }


    /**
     * @return BelongsTo
     */
    public function client(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * @return BelongsTo
     */
    public function status(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * @return BelongsTo
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function workOrder()
    {
        return $this->hasOne(WorkOrder::class);
    }

}
