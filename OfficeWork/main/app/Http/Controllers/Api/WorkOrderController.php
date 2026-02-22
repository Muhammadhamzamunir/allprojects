<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\WorkOrder\StoreWorkOrderRequest;
use App\Http\Requests\Api\WorkOrder\UpdateWorkOrderRequest;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Resources\Api\WorkOrderResource;
use App\Http\Resources\Api\WorkOrdersFaultItemsResource;
use App\Http\Resources\Api\WorkOrdersResource;
use App\Http\Resources\Api\WorkOrderTimerResource;
use App\Http\Services\Api\OrderTypeService;
use App\Http\Services\Api\StatusService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Services\Api\WorkOrderService;
use App\Models\Admin\WorkOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;
use Spatie\Browsershot\Browsershot;

class WorkOrderController extends Controller
{
    public function index(Request $request)
    {
        $workOrders = WorkOrderService::query()->get($request);
        $preferences =  UserTablePreferenceService::get('work_orders');
        return WorkOrdersFaultItemsResource::collection($workOrders->pagination)->additional(
            [
                'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
            ]);
    }

    /**
     * @param StoreWorkOrderRequest $request
     * @return WorkOrderResource
     */
    public function store(StoreWorkOrderRequest $request)
    {
        $workorder =  WorkOrderService::query()->create($request->validated());
        return WOrkOrderResource::make($workorder);
    }

    /**
     * @param WorkOrder $workorder
     * @return string
     */
    public function generatePDF(WorkOrder $workorder): string
    {

        $tenantId = tenant()->id;
        $filename = 'workorder-summary.pdf';

        $env = app()->environment();
        $relativePath = "{$env}/tenant_{$tenantId}/users/{$filename}";

        if (Storage::disk('s3')->exists($relativePath)) {
            Storage::disk('s3')->delete($relativePath);
        }

        $template = view('pdf.workorder' , compact('workorder'))->render();

        $browserShot = Browsershot::html($template)
            ->showBackground()
            ->margins(4, 4, 4, 4)
            ->setNodeBinary(env('NODE_BINARY'))
            ->setIncludePath(env('NODE_PATH'));

        if (!app()->environment('local')) {
            $browserShot
                ->setEnv('PUPPETEER_CACHE_DIR', '/home/ubuntu/.cache/puppeteer')
                ->setChromePath('/var/www/.cache/puppeteer/chrome/linux-131.0.6778.204/chrome-linux64/chrome')
                ->noSandbox()
                ->waitUntilNetworkIdle()
                ->ignoreHttpsErrors()
                ->setEnvironmentOptions([
                    'CHROME_CONFIG_HOME' => storage_path('app/chrome/.config'),
                ]);
        }

        $pdfContent = $browserShot->pdf();

        Storage::disk('s3')->put($relativePath, $pdfContent);

        return Storage::disk('s3')->url($relativePath);
    }


    /**
     * @param Request $request
     * @param WorkOrder $workorder
     * @return WorkOrderTimerResource
     */
    public function timer(Request $request, WorkOrder $workorder): WorkOrderTimerResource
    {
        $timer = WorkOrderService::query()->handleTimer($request, $workorder);
        return WorkOrderTimerResource::make($timer);
    }

    /**
     * @param WorkOrder $workorder
     * @return WorkOrderResource
     */
    public function show(WorkOrder $workorder): WorkOrderResource
    {
        $workorder->load([
            'lead.client.clientable',
            'lead.client.business',
            'references',
            'estimates',
            'orderType',
            'faultItems.faultItemTimers',
            'faultItems.status.status_group',
            'faultItems.quote.quoteItems',
            'faultItems.asset',
            'faultItems.registry'
        ]);
        return WOrkOrderResource::make($workorder);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function workorderSchedule(Request $request): \Illuminate\Http\JsonResponse
    {
        return WorkOrderService::getScheduledWorkOrders($request);
    }

    /**
     * @param WorkOrder $workorder
     * @return JsonResponse
     */
    public function orderSummary(WorkOrder $workorder)
    {
        return response()->json([
            'data' => WorkOrderService::orderSummary($workorder)
        ]);
    }

    public function update(UpdateWorkOrderRequest $request, WorkOrder $workorder)
    {
        $workorder->update($request->validated());
        $workorder->load([
            'lead.client.clientable',
            'lead.client.business',
            'references',
            'estimates',
            'orderType',
            'faultItems.faultItemTimers',
            'faultItems.status.status_group',
            'faultItems.quote.quoteItems',
            'faultItems.asset.fault_items',
            'faultItems.asset',
            'faultItems.registry'
        ]);
        return WOrkOrderResource::make($workorder);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, WorkOrder $workorder)
    {
        $workorder->delete();
    }
}
