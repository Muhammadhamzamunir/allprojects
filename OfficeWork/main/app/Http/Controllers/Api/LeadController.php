<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Lead\StoreLeadRequest;
use App\Http\Requests\Api\Lead\UpdateLeadRequest;
use App\Http\Resources\Api\LeadResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\StatusGroupService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Services\Database\LeadService;
use App\Models\Api\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $leads = LeadService::get($request);
        $preferences = UserTablePreferenceService::get('leads');
        return LeadResource::collection($leads->pagination)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }


    /**
     * @param StoreLeadRequest $request
     * @return LeadResource
     */
    public function store(StoreLeadRequest $request): LeadResource
    {
        DB::transaction(function () use ($request, &$lead) {
            $lead = LeadService::create($request);
        });

        return LeadResource::make($lead);
    }

    /**
     * @param Lead $lead
     * @return LeadResource
     */
    public function show(Lead $lead): LeadResource
    {
        return LeadResource::make($lead);
    }


    public function update(UpdateLeadRequest $request, Lead $lead)
    {
        $data = array_merge($request->validated(), [
            'status_id' => $request->input('status.id'),
            'employee_id' => $request->input('employee.id')
        ]);

        LeadService::update($data, $lead);

        return LeadResource::make($lead);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Api\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function destroy(Lead $lead)
    {
        //
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getStats(Request $request): JsonResponse
    {
        $leads = LeadService::get($request);
        $stats = $this->generateLeadStats($leads);

        return response()->json([
            'stats' => $stats
        ]);
    }

    /**
     * @param $leads
     * @return Collection
     */
    private function generateLeadStats($leads): \Illuminate\Support\Collection
    {
        $statusGroups = StatusGroupService::get('leads')->mapWithKeys(function ($item) {
            return [$item['name'] => [
                'name' => $item['name'],
                'value' => 0,
                'color' => $item['color']
            ]];
        });

        $leadCounts = $leads->all->groupBy('status.status_group.name')->mapWithKeys(function ($group, $key) {
            return [$key => ['value' => count($group)]];
        });

        return $statusGroups->map(function ($item, $key) use ($leadCounts) {
            if ($leadCounts->has($key)) {
                $item['value'] = $leadCounts[$key]['value'];
            }
            return $item;
        })->values();
    }


}
