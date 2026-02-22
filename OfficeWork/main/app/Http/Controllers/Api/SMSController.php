<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Services\Api\SMSService;
use Illuminate\Http\JsonResponse;
use Exception;
use Illuminate\Http\Request;

class SMSController extends Controller
{
    protected $smsService;
    public function __construct(SMSService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required',
        ]);

        try {
            $smsLogs = $this->smsService->getSmsLogs($request);
            return response()->json([
                'data' => $smsLogs,
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'phone' => 'required',
            'message' => 'required',
            'workorder_id' => 'required',
        ]);

        try {
            $sms = $this->smsService->sendSms($request);
            return response()->json($sms);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
