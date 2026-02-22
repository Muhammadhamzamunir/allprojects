<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Vote extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $connection = 'mysql';

    /**
     * @var string
     */
    protected  $table = 'votes';

    protected $fillable = ['user_id', 'votable_id', 'votable_type', 'is_upvote','tenant_id','user_type'];

    /**
     * @return BelongsTo
     */
    public function user()
    {
        if ($this->user_type === 'central') {
            return $this->belongsTo(User::class, 'user_id', 'id');
        }

        return $this->belongsTo(User::class);
    }


    /**
     * @return MorphTo
     */
    public function votable(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo();
    }
}
