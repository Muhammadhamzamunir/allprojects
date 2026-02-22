<?php

namespace App\Http\Services\Api;

use App\Models\Api\FaultItemTimer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FaultItemTimerService
{
    public static int $COUNT = 10;

    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return FaultItemTimer::query();
    }

    public static function query()
    {
        return new FaultItemTimerService();
    }


    /**
     * @param $data
     * @param $fault_item
     * @return mixed
     * @throws \Throwable
     */
    public function store($data, $fault_item): mixed
    {
        DB::transaction(function () use ($data, $fault_item, &$faultItemTimer) {
            $start_time = Carbon::parse(data_get($data, 'start_time'));
            $end_time   = Carbon::parse(data_get($data, 'end_time'));

            $totalDurationInSeconds = $end_time->diffInSeconds($start_time);

            $faultItemTimer = $fault_item->faultItemTimers()->create(
                $data + ['timer' => $totalDurationInSeconds]
            );

            $fault_item->timer +=  $totalDurationInSeconds;
            $fault_item->save();
        });

        return $faultItemTimer->refresh();
    }

    public function updateManually($data, $faultItemTimer): mixed
    {
        DB::transaction(function () use ($data, $faultItemTimer) {
            // Store the old timer value before updating
            $oldTimer = $faultItemTimer->timer ?? 0;
            
            $start_time = Carbon::parse(data_get($data, 'start_time'));
            $end_time   = Carbon::parse(data_get($data, 'end_time'));

            $totalDurationInSeconds = $end_time->diffInSeconds($start_time);

            $faultItemTimer->update(
                $data + ['timer' => $totalDurationInSeconds]
            );

            // Calculate the difference between new and old timer
            $timerDifference = $totalDurationInSeconds - $oldTimer;
            
            // Update the fault_item timer with only the difference
            $fault_item = $faultItemTimer->faultItem;
            $fault_item->timer += $timerDifference;
            $fault_item->save();
        });

        return $faultItemTimer->refresh();
    }
    


    /**
     * @param $data
     * @param $fault_item
     * @return mixed|null
     * @throws \Throwable
     */
    public function update($data, $fault_item): mixed
    {
        $result = null;

        DB::transaction(function () use ($data, $fault_item, &$result) {
            $action = data_get($data, 'action');
            $now    = Carbon::now();

            if ($action === 'start') {
                $timer = $fault_item->faultItemTimers()->create([
                    'action'     => 'start',
                    'start_time' => $now,
                    'user_id'    => Auth::id(),
                ]);

                $result = $timer->fresh();
            }

            if ($action === 'stop') {
                // Find the latest OPEN timer (no end_time yet)
                $prevTimer = $fault_item->faultItemTimers()
                    ->whereNull('end_time')
                    ->latest('start_time')
                    ->first();

                if (!$prevTimer) {
                    $result = null;
                    return;
                }

                $start     = Carbon::parse($prevTimer->start_time);
                $totalDurationInSeconds  = $now->diffInSeconds($start);

                $prevTimer->update([
                    'end_time' => $now,
                    'timer'    => $totalDurationInSeconds,
                    'action'   => 'stop',
                ]);

                $fault_item->timer +=  $totalDurationInSeconds;
                $result = $prevTimer->fresh();
            }

            $fault_item->timer_status = $action;
            $fault_item->save();
        });

        return $result;
    }
}
