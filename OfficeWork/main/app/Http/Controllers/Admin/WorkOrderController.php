<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CheckoutStatusEnum;
use App\Enums\InvoiceStatusEnum;
use App\Enums\InvoiceTypeEnum;
use App\Enums\TicketPhaseStatusEnum;
use App\Enums\WorkOrderStatusEnum;
use App\Facades\Helper;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\WorkOrderResource;
use App\Http\Services\Database\CheckoutService;
use App\Http\Services\Database\FaultItemService;
use App\Http\Services\Database\InvoiceService;
use App\Http\Services\Database\NoteService;
use App\Http\Services\Database\QuoteService;
use App\Http\Services\Database\TicketService;
use App\Http\Services\Database\TicketTeamService;
use App\Http\Services\Database\WorkOrderService;
use App\Models\Admin\Invoice;
use App\Models\Admin\Quote;
use App\Models\Admin\StatusGroup;
use App\Models\Admin\Ticket;
use App\Models\Admin\WorkOrder;
use App\Models\Api\Status;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;


class WorkOrderController extends Controller
{

    /**
     * @return Application|Factory|View
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function index(): Factory|View|Application
    {
        $workOrder = WorkOrderService::build()->getAllWorkOrders();
        return view('dashboard.pages.work_orders._all')->with(['workOrders' => $workOrder]);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): Factory|View|Application
    {
        return view('dashboard.pages.work_orders.add');
    }

    public function tracker(Request $request)
    {   $step = 0;
        $workorder = WorkOrder::find($request->id);
        if(is_null($workorder)){
            return view('app.404');
        }
        $faultItem = $workorder->faultItems->first();
        $faultItemStatus = $faultItem?->status;
        $statuses = StatusGroup::query()->where('groupable_type', '=', 'work_order')->with('statuses')->get();
        foreach ($statuses as $key => $statusGroup) {
            foreach ($statusGroup->statuses as $status) {
                if ($status->id === $faultItemStatus?->id) {
                    $step = $key;
                    return view('app.tracker', compact('statuses', 'step', 'workorder', 'faultItem'));
                }
            }
        }
        return view('app.tracker', compact('statuses', 'step', 'workorder', 'faultItem'));
    }

    /**
     * @param Request $request
     * @param $key
     * @param $id
     * @return JsonResponse
     */
    public function widgetTracker(Request $request, $key, $barcode): JsonResponse
    {
        $workorder = WorkOrder::where('barcode_number', $barcode)->first();

        if (is_null($workorder)) {
            return response()->json(['message' => 'Work order not found'], 404);
        }

        $trackerUrl = url("/{$key}/tracker/{$workorder->id}");

        return response()->json([
            'tracker_url' => $trackerUrl
        ]);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        return WorkOrderService::build()->store($request);
    }
    /**
     * @param Request $request
     * @param WorkOrder $workOrder
     * @return Application|Factory|View
     */
    public function edit(Request $request, WorkOrder $workOrder): Factory|View|Application
    {
        return view('dashboard.pages.work_orders.edit-convert-to-work-order')->with(['workOrder' => $workOrder, 'redirect' => $request->redirect]);
    }

    /**
     * @param Request $request
     * @param WorkOrder $workOrder
     * @return JsonResponse
     */
    public function update(Request $request, WorkOrder $workOrder): JsonResponse
    {
        $workOrder->update([
            'status' =>  $request->status,
            'timer' =>  $request->timer,
            'timer_status' =>  $request->timer_status,
            'technician_id' => $request->technician_id,
        ]);
        return response()->json(['data' => $workOrder]);
    }

    /**
     * @param WorkOrder $workOrder
     * @return RedirectResponse
     */
    public function destroy(WorkOrder $workOrder): RedirectResponse
    {
        $workOrder->delete();
        return redirect()->route('work-order.index');
    }
}
