<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\EmailSetting\StoreEmailSettingRequest;
use App\Http\Requests\Api\EmailSetting\UpdateEmailSettingRequest;
use App\Http\Resources\Api\EmailSettingResource;
use App\Http\Services\Api\EmailSettingService;
use App\Models\Api\EmailSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmailSettingController extends Controller
{
    /**
     * @return EmailSettingResource|JsonResponse
     */
    public function index(): EmailSettingResource|JsonResponse
    {
        $emailSetting = EmailSettingService::build()->first();
        if(is_null($emailSetting)){
            return response()->json(['data' => []]);
        }
        return EmailSettingResource::make($emailSetting);
    }

    /**
     * @param StoreEmailSettingRequest $request
     * @return EmailSettingResource
     */
    public function store(StoreEmailSettingRequest $request): EmailSettingResource
    {
        $emailSetting = EmailSettingService::create($request->validated());
        return EmailSettingResource::make($emailSetting);
    }

    /**
     * @param EmailSetting $emailSetting
     * @return EmailSettingResource
     */
    public function show(EmailSetting $emailSetting): EmailSettingResource
    {
        return EmailSettingResource::make($emailSetting);
    }

    /**
     * @param UpdateEmailSettingRequest $request
     * @param EmailSetting $emailSetting
     * @return EmailSettingResource
     */
    public function update(UpdateEmailSettingRequest $request, EmailSetting $emailSetting): EmailSettingResource
    {
        $emailSetting = EmailSettingService::update($emailSetting, $request->validated());
        return EmailSettingResource::make($emailSetting);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmailSetting $emailSetting)
    {
        //
    }
}
