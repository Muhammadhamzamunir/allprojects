<?php

namespace App\Models\Api;

use App\Models\Admin\FaultItem;
use App\Models\Admin\StatusGroup;
use App\Models\Admin\WorkOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Status extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'default', 'status_group_id', 'is_visible'];

    /**
     * @return BelongsTo
     */
    public function status_group(): BelongsTo
    {
        return $this->belongsTo(StatusGroup::class);
    }

    /**
     * @return HasMany
     */
    public function workorders(): HasMany
    {
        return $this->hasMany(Workorder::class);
    }

    public function fault_items(){
        return $this->hasMany(FaultItem::class);
    }
}
