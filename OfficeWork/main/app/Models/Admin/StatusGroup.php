<?php

namespace App\Models\Admin;

use App\Models\Api\Status;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StatusGroup extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'color', 'default', 'groupable_type'];

    /**
     * @return HasMany
     */
    public function statuses(): HasMany
    {
        return $this->hasMany(Status::class);
    }
}
