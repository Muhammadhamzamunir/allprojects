<?php
namespace App\Traits;
use App\Models\Admin\Ticket;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

trait  PreventsModelEvents {
    /**
     * @return void
     */
    public static function bootPreventsModelEvents(): void
    {
        foreach (static::$prevents as $event) {
            static::{$event}(function (Model $model) {
                return  $model->status != 'converted';
            });
        }
    }
}
