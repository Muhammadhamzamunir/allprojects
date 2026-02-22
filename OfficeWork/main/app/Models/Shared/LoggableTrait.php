<?php
namespace App\Models\Shared;


use App\Models\Admin\Log;

trait LoggableTrait
{
    public function logs()
    {
        return $this->morphMany(Log::class, 'loggable');
    }
}
