<?php

namespace App\Http\Services\Api;

use App\Facades\Helper;
use App\Http\Resources\Api\LogResource;
use App\Http\Services\Vendor\TwilioService;
use App\Models\Admin\WorkOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Exception;

class SMSService
{

    protected $twilioService;

    public function __construct(TwilioService $twilioService)
    {
        $this->twilioService = $twilioService;
    }

    /**
     * @param Request $request
     * @return array|JsonResponse
     */
    public function sendSms(Request $request): JsonResponse|array
    {
        $to = $request->input('phone');
        $message = $request->input('message');
        $workorder = Workorder::find($request->input('workorder_id'));

        if (is_null($workorder)) {
            return response()->json(['error' => 'Work Order not found'], 500);
        }

        $response = $this->twilioService->sendSms($to, $message);

        $dateSent = $response->dateSent ? $response->dateSent : $response->dateCreated;

        $log = Helper::Log($workorder, 'sms', [
            'sid' => $response->sid,
            "created_by" => Auth::user(),
            "description" => $message
        ], $dateSent);

        return [
            'data' => [
                'sid' => $response->sid,
                'to' => $response->to,
                'from' => $response->from,
                'sender' => Auth::user()->full_name,
                'body' => $response->body,
                'status' => $response->status,
                'date_sent' => $dateSent->format('Y-m-d\TH:i:s.u\Z'),
                'error_message' => $response->errorMessage,
            ],
            'log' => LogResource::make($log),
        ];
    }

    public function receiveSms(Request $request)
    {

    }
    public function getSmsLogs(Request $request): array
    {
        $filters = [];
        if ($request->has('phone')) {
            $filters['to'] = $request->input('phone');
        }

        if ($request->has('date')) {
            $filters['dateSentAfter'] = Carbon::now()->subWeek()->toDateString();
        }

        $pageToken = $request->input('pageToken', null);

        try {
            $result = $this->twilioService->getSmsLogs($filters, $pageToken);
            $messages = $result['messages'];
            $nextPageToken = $result['nextPageToken'];
            $logs = [];

            $sids = array_map(fn($message) => $message->sid, $messages);

            $logsBySid = \App\Models\Admin\Log::where('type', 'sms')
                ->whereIn('metadata->sid', $sids)
                ->selectRaw('JSON_UNQUOTE(JSON_EXTRACT(metadata, "$.sid")) as sid, JSON_EXTRACT(metadata, "$.created_by") as created_by')
                ->pluck('created_by', 'sid')
                ->map(function ($created_by) {
                    $decoded = json_decode($created_by, true);
                    return $decoded['full_name'] ?? null;
                })
                ->all();

            foreach ($messages as $message) {
                $created_by = $logsBySid[$message->sid] ?? null;
                $logs[] = [
                    'sid' => $message->sid,
                    'to' => $message->to,
                    'from' => $message->from,
                    'sender' => $created_by,
                    'body' => $message->body,
                    'status' => $message->status,
                    'date_sent' => $message->dateSent ? $message->dateSent->format('Y-m-d\TH:i:s.u\Z') : null,
                    'error_message' => $message->errorMessage,
                ];
            }

            return [
                'logs' => $logs,
                'nextPageToken' => $nextPageToken
            ];
        } catch (\Exception $e) {
            Log::error('Failed to retrieve Twilio logs: ' . $e->getMessage());
            throw $e;
        }
    }
}
