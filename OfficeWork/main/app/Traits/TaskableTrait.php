<?php

namespace App\Traits;
use App\Models\Admin\Task;

trait TaskableTrait
{
    public function tasks()
    {
        return $this->morphToMany(Task::class, 'taskable');
    }
}
