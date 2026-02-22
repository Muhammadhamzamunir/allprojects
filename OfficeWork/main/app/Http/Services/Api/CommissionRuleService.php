<?php

namespace App\Http\Services\Api;

use App\Models\Api\Accessory;
use App\Models\Api\CommissionRule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class CommissionRuleService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return CommissionRule::query();
    }

    /**
     * @return CommissionRuleService
     */
    public static function query(): CommissionRuleService
    {
        return new self();
    }

    /**
     * @return Builder[]|Collection
     */
    public static function get(): Collection|array
    {
        return self::build()->get();
    }


    /**
     * @param $request
     * @return mixed
     */
    public static function create($data): mixed
    {
       DB::transaction(function () use ($data, &$commissionRule) {
           $commissionRule = self::build()->create($data);
           self::syncEntityEventMapping($commissionRule);
       });
       return $commissionRule->refresh();
    }

    /**
     * @param $request
     * @param $commissionRule
     * @return mixed
     */
    public static function update($data, $commissionRule): mixed
    {
        DB::transaction(function () use ($data, $commissionRule) {
            $commissionRule->update($data);
            self::syncEntityEventMapping($commissionRule);
        });

        return $commissionRule->refresh();
    }

    /**
     * @param $commissionRule
     * @return void
     */
    public static function delete($commissionRule): void
    {
        $metadata = $commissionRule->metadata;
        $status = isset($metadata['status']['name']) && !empty($metadata['status']['name']) ? $metadata['status']['name'] : null;
        $entityMappers = EntityEventMappingService::build()
            ->where([
                ['entity_type', $metadata['entity']],
                ['event_name', $metadata['event']],
            ])
            ->when(!is_null($status), function ($query) use ($status){
                return $query->whereRaw('actions IS NOT NULL AND JSON_TYPE(actions) = "OBJECT" AND
                 JSON_CONTAINS_PATH(actions, "one", "$.commission.conditions.status")
                 AND JSON_UNQUOTE(JSON_EXTRACT(actions, "$.commission.conditions.status")) = ?', [$status]
                );
            })->get();

        foreach ($entityMappers as $entityMapper) {
            $entityMapper->delete();
        }

        $commissionRule->delete();
    }

    /**
     * @param $request
     * @param $employee
     * @return mixed
     */
    public static function applyEmployeeCommissionRules($request, $employee): mixed
    {
        $employee->commissions_rules()->sync($request->input('commission_rules'));
        return $employee->commissions_rules;
    }

    private static function syncEntityEventMapping($commissionRule): void
    {
        $metadata = $commissionRule->metadata;

        $mappingData = [
            'entity_type' => $metadata['entity'] ?? '',
            'event_name' => $metadata['event'] ?? '',
            'inputs' => [
                'status' => $metadata['status'] ?? ''
            ],
            'actions' => [
                'commission' => [
                    'handler' => '',
                    'configurable' => [],
                    'conditions' => [
                        'status' => isset($metadata['status']['name']) && !empty($metadata['status']['name']) ? $metadata['status']['name'] : '',
                    ],
                ]
            ],
        ];

        $entityMapper = EntityEventMappingService::build()
            ->where([
                ['entity_type', $mappingData['entity_type']],
                ['event_name', $mappingData['event_name']],
            ])
            ->whereRaw('JSON_CONTAINS_PATH(actions, "one", "$.commission.conditions")')
            ->first();

        if ($entityMapper) {
            EntityEventMappingService::update($mappingData, $entityMapper);
        } else {
            EntityEventMappingService::create($mappingData);
        }
    }

}
