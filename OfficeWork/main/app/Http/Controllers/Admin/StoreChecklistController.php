<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\StoreChecklistService;
use App\Models\Admin\ChecklistItem;
use App\Models\Admin\StoreChecklist;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class StoreChecklistController extends Controller
{
    /**
     * @return Application|Factory|View
     */
    public function index(): Factory|View|Application
    {
        return view('dashboard.pages.checklists.index');
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): View|Factory|Application
    {
        return view('dashboard.pages.checklists.create');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function search(Request $request): JsonResponse
    {
        return response()->json( StoreChecklistService::build()->getDeviceChecklist($request->device));
    }

    /**
     * @param Request $request
     * @return void
     */
    public function store(Request $request): void
    {
        StoreChecklistService::build()->storeChecklist($request);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function storeType(Request $request): RedirectResponse
    {
        StoreChecklistService::build()->storeType($request);
        return redirect()->route('store-checklist.index');
    }

    /**
     * @param Request $request
     * @return void
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function update(Request $request): void
    {
        $checklist = ChecklistItem::where('id', $request->item_db_id)->first();
        $checklist->name = $request->item;
        $checklist->update();
    }

    /**
     * @param Request $request
     * @return void
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function destroy(Request $request): void
    {
        $storeChecklist = StoreChecklistService::build()->getDeviceTypeChecklist($request->device, $request->type);
        $checklist_item = $storeChecklist->checklistItems->where('id', $request->item)->first();
        $storeChecklist->checklistItems()->detach([$checklist_item->id]);
    }
}
