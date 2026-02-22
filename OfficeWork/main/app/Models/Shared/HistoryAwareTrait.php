<?php
namespace App\Models\Shared;


use App\Models\Admin\Log;
use Illuminate\Support\Facades\Auth;

trait HistoryAwareTrait
{
    /**
     * @return void
     */
    public static function boot(): void
    {
        parent::boot();

        self::created(function($model){
            dd($model);
            $model->logs()->save(new Log([
                'action' => 'create',
                'metadata' => collect([
                    "by" => Auth::user()->id
                ])->toJson()
            ]));
        });

        self::updated(function($model){
            $model->logs()->save(new Log([
                'action' => 'update',
                'metadata' => collect([
                    "by" => Auth::user()->id
                ])->toJson()
            ]));
        });

        self::deleted(function($model){
            $model->logs()->save(new Log([
                'action' => 'archive',
                'metadata' => collect([
                    "by" => Auth::user()->id
                ])->toJson()
            ]));
        });
    }
}
