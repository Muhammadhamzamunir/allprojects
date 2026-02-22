<?php

namespace App\Models\Api;

use App\Models\Admin\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Notification extends Model
{
    protected $fillable = ['notifiable_id', 'notifiable_type', 'message'];

    /**
     * @param $value
     * @return mixed
     */
    public function getMessageAttribute($value): mixed
    {
        return json_decode($value, true);
    }

    /**
     * @param $value
     * @return void
     */
    public function setMessageAttribute($value): void
    {
        $this->attributes['message'] = json_encode($value);
    }

    /**
     * @return BelongsToMany
     */
    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'notification_user')
            ->withPivot('is_read')
            ->withTimestamps();
    }

    /**
     * @return MorphTo
     */
    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }
}
