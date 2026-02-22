<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LogService
{
    /**
     * @return Log
     */
    public static function query(): Log
    {
        return new Log();
    }


    /**
     * @return LogService
     */
    public static function build(): LogService
    {
        return new self();
    }

    /**
     * @param $entity
     * @return void
     */
    public function create($entity): void
    {
        if ($entity->wasRecentlyCreated){
            $entity->logs()->save(new Log([
                'action' => 'create',
                'metadata' => collect([
                    "at" => Carbon::now()->toDateTimeString(),
                    "by" => Auth::user()->id
                ])->toJson()
            ]));
        }

        if ($entity->wasChanged()){
            $entity->logs()->save(new Log([
                'action' => 'update',
                'metadata' => collect([
                    "at" => Carbon::now()->toDateTimeString(),
                    "by" => Auth::user()->id
                ])->toJson()
            ]));
        }
    }

}
