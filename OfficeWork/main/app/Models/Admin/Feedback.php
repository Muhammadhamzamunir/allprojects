<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use App\Facades\Helper;
class Feedback extends Model
{
    use HasFactory;

    /**
     * @var string
     */
    protected $connection = 'mysql';

    /**
     * @var string
     */
    protected  $table = 'feedbacks';

    protected $fillable = [
        'type',
        'uid',
        'title',
        'status',
        'comment',
        'image',
        'created_by',
        'parent_id',
    ];

    protected $casts = [
        'created_by' => 'array'
    ];

/**
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (is_null($model->parent_id)) {
                $latest_model = self::whereNull('parent_id')->orderBy('id', 'desc')->first();
                $id = $latest_model && !is_null($latest_model->uid) ? Helper::getUniqueId($latest_model) : '0786';
                $model->uid = '#' . $id;
            } else {
                $model->uid = null; 
            }
        });
    }
    /**
     * @return MorphMany
     */
    public function votes(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(Vote::class, 'votable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function replies(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Feedback::class, 'parent_id');
    }

    /**
     * @return BelongsTo
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Feedback::class, 'parent_id');
    }
}
