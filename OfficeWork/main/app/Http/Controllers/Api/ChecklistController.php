<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Checklists\StoreChecklistRequest;
use App\Http\Requests\Api\Checklists\UpdateChecklistRequest;
use App\Http\Resources\Api\ChecklistResource;
use App\Http\Services\Api\ChecklistService;
use App\Models\Admin\Checklist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class ChecklistController extends Controller
{

    /**
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
       $checklists = ChecklistService::get();
       return  ChecklistResource::collection($checklists);
    }


    /**
     * @param StoreChecklistRequest $request
     * @return ChecklistResource
     */
    public function store(StoreChecklistRequest $request): ChecklistResource
    {
        $checklist = ChecklistService::create($request);
        return ChecklistResource::make($checklist);
    }


    /**
     * @param $type
     * @return JsonResponse
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function show($type): JsonResponse
    {

    }


    /**
     * @param UpdateChecklistRequest $request
     * @param Checklist $checklist
     * @return ChecklistResource
     */
    public function update(UpdateChecklistRequest $request, Checklist $checklist): ChecklistResource
    {
        ChecklistService::update($request, $checklist);
        return ChecklistResource::make($checklist);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
