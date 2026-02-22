<?php

namespace App\Http\Services\Api;

use App\Events\Api\NewNotification;
use App\Models\Admin\Discount;
use App\Models\Admin\Log;
use App\Models\Admin\Task;
use App\Models\Admin\Tax;
use App\Models\Admin\TaxClass;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class TaskService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function query(): Builder
    {
        return Task::query();
    }

    /**
     * @param $request
     * @return mixed
     */
        public static function get($request): mixed
        {
            $build = self::query()->with([ 'assignedBy', 'assignedTo', 'assignedBy.roles', 'assignedTo.roles', 'workOrder' ]);
            $build->when(!empty(json_decode($request->input('date_range'))), function ($query) use ($request) {
                $dateRange = json_decode($request->get('date_range'), true);
                if (count($dateRange) == 2) {
                    $query->whereBetween('created_at', $dateRange);
                }
            });
            $build->when($request->filled('filters'), function ($query) use ($request) {
                $filters = json_decode($request->get('filters'), true);
                if (is_array($filters)) {
                    $query->where(function ($query) use ($filters) {
                        foreach ($filters as $filter) {
                            if (!empty($filter['selected'])) {
                                if ($filter['id'] === 'status') {
                                    $query->where(function ($q) use ($filter) {
                                        foreach ($filter['selected'] as $status) {
                                            if ($status === 'completed') {
                                                $q->orWhere('completed', true);
                                            } elseif ($status === 'overdue') {
                                                $q->orWhere(function ($subQuery) {
                                                    $subQuery->where('due_date', '<', now()->startOfDay())
                                                        ->where('completed', false);
                                                });
                                            } elseif ($status === 'upcoming') {
                                                $q->orWhere(function ($subQuery) {
                                                    $subQuery->where('due_date', '>', now()->endOfDay())
                                                        ->where('completed', false);
                                                });
                                            } elseif ($status === 'today') {
                                                $q->orWhere(function ($subQuery) {
                                                    $subQuery->whereDate('due_date', now()->toDateString())
                                                        ->where('completed', false);
                                                });
                                            } else {
                                                // Default fallback for named statuses from the 'status' relationship
                                                $q->orWhereHas('status', function ($statusQuery) use ($status) {
                                                    $statusQuery->where('name', $status);
                                                });
                                            }
                                        }
                                    });
                                }
                                else if ($filter['id'] === 'branches') {
                                    $query->whereIn('business_branch_id', $filter['selected']);
                                }else {
                                    $query->whereIn($filter['id'], $filter['selected']);
                                }
                            }
                        }
                    });
                }
            });
            $build->when($request->filled('query'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('title', 'like', '%' . $request->input('query') . '%')
                        ->orWhere('description', 'like', '%' . $request->input('query') . '%')
                        ->orWhereHas('assignedBy', function ($query) use ($request) {
                            $query->where('first_name', 'like', '%' . $request->input('query') . '%')
                                ->orWhere('last_name', 'like', '%' . $request->input('query') . '%')
                                ->orWhere('email', 'like', '%' . $request->input('query') . '%');
                        })->orWhereHas('assignedTo', function ($query) use ($request) {
                            $query->where('first_name', 'like', '%' . $request->input('query') . '%')
                                ->orWhere('last_name', 'like', '%' . $request->input('query') . '%')
                                ->orWhere('email', 'like', '%' . $request->input('query') . '%');

                        });
                });
            });
            return $build->latest()->paginate((int)$request->input('count') ?? self::$COUNT);
        }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$task) {
           $task = self::query()->create([
               'title' => $data['title'],
               'description' => $data['description'],
               'due_date' => isset($data['due_date']) ? \Carbon\Carbon::parse($data['due_date'])->format('Y-m-d H:i:s') : null,
               'assigned_to' => $data['assigned']['id'] ?? null,
               'assigned_by' => $data['created_by']['id'] ?? null,
               'work_order_id' => $data['work_order_id'] ?? null,
           ]);

            $userIds = !is_null($data['assigned']) ? [ $data['assigned']['id'] ] : [];
            if(!empty($userIds)){
                event(new NewNotification($task, [
                    'title' => "{$data['created_by']['full_name']} assigned you a task",
                    'content' => "{$data['title']}.",
                    'icon' => 'TagIcon',
                    'image' => $data['created_by']['image']
                ],$userIds));
            }
        });

        return $task->refresh();
    }

    public static function update($request , $task)
    {
        DB::transaction(function () use ($request, $task) {
          $task->update([
              'title' => $request['title'],
              'description' => $request['description'],
              'due_date' => isset($request['due_date']) ? \Carbon\Carbon::parse($request['due_date'])->format('Y-m-d H:i:s') : null,
              'assigned_to' => $request['assigned']['id'] ?? null,
              'assigned_by' => $request['created_by']['id'] ?? null,
              'work_order_id' => $request['work_order_id'] ?? null,
              'completed' => $request['completed']
          ]);
          $task->save();

            $log = Log::where('type', 'task')
                ->where('metadata->task_id', $task->id)
                ->first();

            if (!is_null($log)) {
                $metadata = json_decode($log->metadata, true);
                $metadata['completed'] = (boolean) $request->input('completed');
                $log->metadata = json_encode($metadata);
                $log->save();
            }
        });
        return $task->refresh();
    }

    /**
     * @param $tasksIds
     * @return mixed
     */
    public static function markAsComplete($tasksIds): mixed
    {
        return DB::transaction(function () use ($tasksIds) {
            self::query()->whereIn('id', $tasksIds)->update(['completed' => true]);
            return self::query()->whereIn('id', $tasksIds)->get();
        });
    }
}
