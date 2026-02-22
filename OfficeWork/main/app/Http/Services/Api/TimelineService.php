<?php

namespace App\Http\Services\Api;

use App\Events\Api\NewNotification;
use App\Facades\Helper;
use App\Http\Services\Database\AttachmentService;
use App\Http\Services\Vendor\S3Service;
use App\Models\Admin\Attachment;
use App\Models\Admin\Log;
use App\Models\Admin\Note;
use App\Models\Admin\Task;
use App\Models\Admin\WorkOrder;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class TimelineService
{

    /**
     * @return TimelineService
     */
    public static function query(): TimelineService
    {
        return new self();
    }

    public function get($data): mixed
    {
        $filters = data_get($data, 'filters', []);
        if($filters){
            $filters = json_decode($filters, true);
        }
        $includeLogs = empty($filters) || in_array('log', $filters, true) || in_array('task', $filters, true) || in_array('comment', $filters, true);
        $includeAttachments = empty($filters) || in_array('attachment', $filters, true);
        $queries = [];

        if(data_get($data, 'fault_item_id')){
            $fault_item = FaultItemService::build()->where('id', data_get($data, 'fault_item_id'))->first();

            if ($includeLogs && $fault_item->workOrder->logs()->exists()) {
                $logsQuery = $fault_item->workOrder->logs()
                    ->select(
                        'logs.id',
                        'type',
                        'metadata',
                        DB::raw('logs.created_at as created_at'),
                        DB::raw("'log' as source")
                    )
                    ->getQuery();
                $queries[] = $logsQuery;
            }

            if ($includeAttachments && $fault_item->workOrder->attachments()->exists()) {
                $attachmentsQuery = $fault_item->workOrder->attachments()
                    ->select(
                        'attachments.id',
                        'type',
                        'metadata',
                        DB::raw('attachments.created_at as created_at'),
                        DB::raw("'attachment' as source")
                    )
                    ->getQuery();
                $queries[] = $attachmentsQuery;
            }

            // Build query for logs if available
            if ($includeLogs && $fault_item->logs()->exists()) {
                $logsQuery = $fault_item->logs()
                    ->select(
                        'logs.id',
                        'type',
                        'metadata',
                        DB::raw('logs.created_at as created_at'),
                        DB::raw("'log' as source")
                    )
                    ->getQuery();
                $queries[] = $logsQuery;
            }

            // Build query for attachments if available
            if ($includeAttachments && $fault_item->attachments()->exists()) {
                $attachmentsQuery = $fault_item->attachments()
                    ->select(
                        'attachments.id',
                        'type',
                        'metadata',
                        DB::raw('attachments.created_at as created_at'),
                        DB::raw("'attachment' as source")
                    )
                    ->getQuery();
                $queries[] = $attachmentsQuery;
            }

        }else{
            $workOrder = WorkOrderService::build()->where('id', data_get($data, 'work_order_id'))->first();
            if ($includeLogs && $workOrder->logs()->exists()) {
                $logsQuery = $workOrder->logs()
                    ->select(
                        'logs.id',
                        'type',
                        'metadata',
                        DB::raw('logs.created_at as created_at'),
                        DB::raw("'log' as source")
                    )
                    ->getQuery();
                $queries[] = $logsQuery;
            }

            if ($includeAttachments && $workOrder->attachments()->exists()) {
                $attachmentsQuery = $workOrder->attachments()
                    ->select(
                        'attachments.id',
                        'type',
                        'metadata',
                        DB::raw('attachments.created_at as created_at'),
                        DB::raw("'attachment' as source")
                    )
                    ->getQuery();
                $queries[] = $attachmentsQuery;
            }

        }

        // Handle case where no queries are available
        if (empty($queries)) {
            return new \Illuminate\Pagination\CursorPaginator([], 10);
        }

        // Combine queries with UNION
        $combinedQuery = array_shift($queries); // Start with the first query
        foreach ($queries as $query) {
            $combinedQuery->union($query);
        }

        // Apply filters
        if (!empty($filters)) {
            $combinedQuery->whereIn('type', $filters);
        }

        // Sort and paginate
        $combinedQuery->orderBy('created_at', 'desc');
        $perPage = 10;
        $paginated = $combinedQuery->cursorPaginate($perPage);

        return $paginated;
    }


    /**
     * @param $activity
     * @return Attachment|Log|Model|mixed|void
     */
    public static function store($activity)
    {
        if(data_get($activity, 'fault_item_id')){
            $model = FaultItemService::build()->where('id', data_get($activity, 'fault_item_id'))->firstOrFail();
        }else{
            $model = WorkOrderService::build()->where('id', data_get($activity, 'work_order_id'))->firstOrFail();
        }

        if($activity['type'] === 'comment'){
            if(in_array($activity['metadata']['label'], ['Diagnostics Note', 'Technician Note', 'General Note', 'Receipt Note'])){
                $note = Note::updateOrCreate(['id' => null], [
                    'type' => $activity['metadata']['label'],
                    'metadata' => json_encode($activity['metadata']),
                    'created_by' => $activity['metadata']['created_by']['id'],
                    'business_branch_id' => branch()->id,
                    'created_at' => Carbon::parse($activity['created_at']) ?? Carbon::now()
                ]);

                if($note->wasRecentlyCreated){
                    $model->notes()->save($note);
                }
            }


            $userIds = !is_null($activity['metadata']['assigned']) ? [ $activity['metadata']['assigned']['id'] ] : [];
            if(!empty($userIds)){
                event(new NewNotification($model, [
                    'title' => "{$activity['metadata']['created_by']['full_name']} tagged you in a {$activity['metadata']['label']}.",
                    'content' => "{$activity['metadata']['description']}.",
                    'icon' => 'ChatBubbleLeftEllipsisIcon',
                    'image' => $activity['metadata']['created_by']['image']
                ],$userIds));
            }

            return Helper::Log($model,  $activity['type'], $activity['metadata'], $activity['created_at']);
        }

        if ($activity['type'] === 'task') {
            if (is_null($activity['id'])) {
                $task = Task::create([
                    'title'       => $activity['metadata']['title'],
                    'description' => $activity['metadata']['description'] ?? null,
                    'due_date'    => $activity['metadata']['due_date'] ?? null,
                    'assigned_by' => $activity['metadata']['assigned_by']['id'] ?? null,
                    'assigned_to' => $activity['metadata']['assigned_to']['id'] ?? null,
                    'business_branch_id' => branch()->id,
                    'created_at'  => \Carbon\Carbon::parse($activity['created_at']) ?? now(),
                ]);
                if($task->wasRecentlyCreated){
                    $model->tasks()->save($task);
                }

                $merge_task_id = array_merge($activity['metadata'], [
                    'task_id' => $task->id
                ]);

                return Helper::Log(
                    $model,
                    $activity['type'],
                    $merge_task_id,
                    $activity['created_at']
                );
            } else {
                $task = Task::find($activity['metadata']['task_id']);
                if ($task) {
                    $task->completed = (bool) $activity['metadata']['completed'];
                    $task->save();
                }
                return Log::updateOrCreate(
                    ['id' => $activity['id']], [
                        'metadata' => json_encode($activity['metadata']),
                    ]
                );
            }
        }


        if($activity['type'] === 'attachment'){
            $files = self::query()->manageFile($activity);
            $activity['metadata']['files'] = $files;
            $attachment = Attachment::updateOrCreate(['id' => $activity['id']], [
                'type' => $activity['type'],
                'metadata' => json_encode($activity['metadata']),
                'created_by' => $activity['metadata']['created_by']['id'],
                'business_branch_id' => branch()->id,
                'created_at' => Carbon::parse($activity['created_at']) ?? Carbon::now()
            ]);

            if($attachment->wasRecentlyCreated){
                $model->attachments()->save($attachment);
            }
            return $attachment;
        }
    }

    /**
     * @param $request
     * @param $model
     * @return void
     */
    public function syncNotesAttachments($request, $model): void
    {
        $request_attachments = collect($request->input('timeline'))->where('type','=', 'attachment')->pluck('id')->filter()->toArray() ?? [];
        $post_Attachments = $model->attachments->pluck('id')->toArray() ?? [];
        $this->syncFiles($request_attachments, $post_Attachments);

        foreach ($request->input('timeline') as $activity){
            if($activity['type'] === 'comment' && is_null($activity['id'])){
                if(in_array($activity['metadata']['label'], ['Diagnostics Note', 'Technician Note', 'General Note', 'Receipt Note'])){
                    $note = Note::updateOrCreate(['id' => $activity['id']], [
                        'type' => $activity['metadata']['label'],
                        'metadata' => json_encode($activity['metadata']),
                        'created_by' => $activity['metadata']['created_by']['id'],
                        'business_branch_id' => $request->branch,
                        'created_at' => Carbon::parse($activity['created_at']) ?? Carbon::now()
                    ]);

                    if($note->wasRecentlyCreated){
                        $model->notes()->save($note);
                    }
                }

                Helper::Log($model,  $activity['type'], $activity['metadata'], $activity['created_at']);

                $userIds = !is_null($activity['metadata']['assigned']) ? [ $activity['metadata']['assigned']['id'] ] : [];
                if(!empty($userIds)){
                    event(new NewNotification($model, [
                        'title' => "{$activity['metadata']['created_by']['full_name']} tagged you in a {$activity['metadata']['label']}.",
                        'content' => "{$activity['metadata']['description']}.",
                        'icon' => 'ChatBubbleLeftEllipsisIcon',
                        'image' => $activity['metadata']['created_by']['image']
                    ],$userIds));
                }
            }

            if($activity['type'] === 'task'){
                if(is_null($activity['id'])){
                    $array_Merge = array_merge($activity['metadata'], [
                        'work_order_id' => $model->id
                    ]);
                    $task =  TaskService::create($array_Merge);
                    $merge_task_id = array_merge($activity['metadata'], [
                        'task_id' => $task->id
                    ]);
                    Helper::Log($model,  $activity['type'], $merge_task_id, $activity['created_at']);
                }else{
                    $task = TaskService::query()->find($activity['metadata']['task_id']);
                    if (!is_null($task)) {
                        $task->completed = (boolean)$activity['metadata']['completed'];
                        $task->save();
                    }
                    Log::updateOrCreate(['id' => $activity['id']], [
                        'metadata' => json_encode($activity['metadata']),
                    ]);
                }

            }

            if($activity['type'] === 'attachment'){
                $files = $this->manageFile($activity);
                $activity['metadata']['files'] = $files;
                $attachment = Attachment::updateOrCreate(['id' => $activity['id']], [
                    'type' => $activity['type'],
                    'metadata' => json_encode($activity['metadata']),
                    'created_by' => $activity['metadata']['created_by']['id'],
                    'business_branch_id' => $request->branch,
                    'created_at' => Carbon::parse($activity['created_at']) ?? Carbon::now()
                ]);

                if($attachment->wasRecentlyCreated){
                    $model->attachments()->save($attachment);
                }

            }
        }
    }

    /**
     * @param $activity
     * @return array
     */
    protected function manageFile($activity): array
    {
        $files = [];
        $imageMimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        foreach ($activity['metadata']['files'] as $file) {
            if(is_null($activity['id'])){
                $fileData = $file['content'];
                $fileData = substr($fileData, strpos($fileData, ",") + 1);
                $decodedData = base64_decode($fileData);

                $tenantId = tenant()->id;
                $filename = uniqid() . '_' . $file['name'];

                if (in_array($file['type'], $imageMimeTypes)) {
                    $tempFilePath = sys_get_temp_dir() . '/' . $filename;
                    file_put_contents($tempFilePath, $decodedData);

                    $optimizerChain = OptimizerChainFactory::create();
                    $optimizerChain->optimize($tempFilePath);

                    $optimizedData = file_get_contents($tempFilePath);
                    $fileSize = strlen($optimizedData);

                    unlink($tempFilePath);

                    $env = app()->environment();
                    $url = S3Service::uploadFile($optimizedData, "{$env}/tenant_{$tenantId}/attachments/{$filename}");
                } else {
                    $fileSize = strlen($decodedData);
                    $env = app()->environment();
                    $url = S3Service::uploadFile($decodedData, "{$env}/tenant_{$tenantId}/attachments/{$filename}");
                }

                $files[] = [
                    'name' => $file['name'],
                    'type' => $file['type'],
                    'content' =>  $url,
                    'size' => $fileSize
                ];
            }else{
                $files[] = [
                    'name' => $file['name'],
                    'type' => $file['type'],
                    'content' => $file['content'],
                ];
            }
        }

        return $files;
    }

    /**
     * @param $request_attachments
     * @param $post_Attachments
     * @return void
     */
    protected function syncFiles($request_attachments, $post_Attachments): void
    {
        $removed_Attachments = array_diff($post_Attachments, $request_attachments);
        if(!empty($removed_Attachments)){
            foreach ($removed_Attachments as $attachment){
                AttachmentService::build()->removeAttachment($attachment);
            }
        }
    }
}
