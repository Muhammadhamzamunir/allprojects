<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $name
 * @property string $metadata
 * @property string $html
 * @property string $type
 */
class Template extends Model
{
    use HasFactory;

    protected $table = 'print_templates';

    protected $fillable = [
        'name',
        'metadata',
        'html',
        'type'
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    /**
     * @return HasMany
     */
    public function messageNotifications(): HasMany
    {
        return $this->hasMany(MessageNotification::class);
    }

}
