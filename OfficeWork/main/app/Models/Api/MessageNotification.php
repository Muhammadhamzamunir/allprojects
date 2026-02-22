<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $name
 * @property string $for
 * @property string $metadata
 * @property string $template_id
 */
class MessageNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'for',
        'metadata',
        'template_id'
    ];

    protected $casts = [
        'metadata' => 'json',
    ];

    /**
     * @return BelongsTo
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class, 'template_id');
    }
}
