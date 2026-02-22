<?php

namespace App\Models\Api;

use App\Models\Admin\FaultItem;
use App\Models\Admin\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FaultItemTimer extends Model
{
    use HasFactory;

    protected $fillable = [
        'start_time',
        'end_time',
        'timer',
        'user_id',
        'fault_item_id',
    ];

    /**
     * @var string[]
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    /**
     * @return BelongsTo
     */
    public function faultItem() : BelongsTo 
    {
        return $this->belongsTo(FaultItem::class);
    }
}
