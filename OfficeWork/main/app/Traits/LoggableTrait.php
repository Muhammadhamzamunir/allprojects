<?php
namespace App\Traits;
use App\Models\Admin\Log;
use Illuminate\Database\Eloquent\Relations\MorphMany;
trait  LoggableTrait {
    /**
     * @return MorphMany
     */
    public function logs(): MorphMany
    {
        return $this->morphMany(Log::class, 'loggable');
    }
}
