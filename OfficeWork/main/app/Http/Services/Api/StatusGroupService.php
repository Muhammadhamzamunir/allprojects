<?php

namespace App\Http\Services\Api;

use App\Http\Resources\Api\StatusWorkOrderResource;
use App\Http\Services\Api\WorkOrderService;
use App\Models\Admin\StatusGroup;
use App\Models\Admin\FaultItem;
use App\Models\Admin\WorkOrder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StatusGroupService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return StatusGroup::query();
    }

    public static function nextStatusWorkorders(Request $request): \Illuminate\Http\JsonResponse
    {
            $cursor = $request->input('cursor');
            if (!$cursor) {
                return response()->json(['message' => 'Cursor is required'], 400);
            }

            $decodedCursor = base64_decode($cursor);
            if ($decodedCursor === false) {
                return response()->json(['message' => 'Invalid cursor format'], 400);
            }

            $cursorParts = explode(':', $decodedCursor);
            if (count($cursorParts) !== 2) {
                return response()->json(['message' => 'Invalid cursor format'], 400);
            }

            [$statusId, $lastFaultItemId] = $cursorParts;

            $nestedRelationships = [
                'workOrder.orderType',
                'workOrder.payments',
                'status.status_group',
                'workOrder.lead.client.clientable' => function ($query) {
                    $query->select('id', 'first_name', 'last_name');
                },
                'employee' => function ($query) {
                    $query->select('id', 'first_name', 'last_name', 'image');
                }
            ];

            $perPage = 5;

            // Fetch paginated fault items for this status
            $faultItemsQuery = FaultItem::query()
                ->where('status_id', $statusId)
                ->where('id', '<', $lastFaultItemId)
                ->with($nestedRelationships)
                ->orderBy('id', 'desc')
                ->limit($perPage + 1);

            $faultItems = $faultItemsQuery->get();
            $hasMore = $faultItems->count() > $perPage;
            $faultItems = $faultItems->take($perPage);

            $nextCursor = null;
            if ($hasMore) {
                $lastFaultItem = $faultItems->last();
                $nextCursor = base64_encode($statusId . ':' . $lastFaultItem->id);
            }

            // Add summary to each work order
            $faultItems->each(function ($faultItem) {
                if ($faultItem->workOrder) {
                    $faultItem->workOrder->summary = WorkOrderService::orderSummary($faultItem->workOrder);
                }
            });

            return response()->json([
                'fault_items' => $faultItems,
                'fault_items_pagination' => [
                    'per_page' => $perPage,
                    'next_cursor' => $nextCursor,
                    'has_more' => $hasMore
                ]
            ]);
    }
    /**
     * @param $request
     * @return mixed
     */
    public static function get($request): mixed
    {
        $query = self::build();

        if ($request instanceof Request) {
            $query->when($request->has('groupable_type'), function (Builder $builder) use ($request) {
                $groupable_type = json_decode($request->input('groupable_type'));
                if(is_null($groupable_type)) {
                    $builder->where('groupable_type', $request->input('groupable_type'));
                }else{
                    $builder->whereIn('groupable_type', $groupable_type);
                }
            });
        } elseif (is_string($request)) {
            $query->where('groupable_type', $request);
        }

        $with = $request instanceof Request ? (json_decode($request->input('with'), true) ?? []) : [];

        $relationships = [];

        if (in_array('statuses.fault_items', $with)) {
            $nestedRelationships = [
                'workOrder.orderType',
                'workOrder.payments',
                'status.status_group',
                'workOrder.lead.client.clientable' => function ($query) {
                    $query->select('id', 'first_name', 'last_name');
                },
                'employee' => function ($query) {
                    $query->select('id', 'first_name', 'last_name', 'image');
                },
            ];

            foreach ($with as $relation) {
                if (str_starts_with($relation, 'statuses.fault_items.')) {
                    $nested = str_replace('statuses.fault_items.', '', $relation);
                    $nestedRelationships[] = $nested;
                }
            }

            if (!empty($nestedRelationships)) {
                $relationships['statuses.fault_items'] = function ($query) use ($nestedRelationships) {
                    $query->with($nestedRelationships);
                };
            } else {
                $relationships[] = 'statuses.fault_items';
            }

        }

        if (in_array('statuses.status_group', $with)) {
            $relationships[] = 'status_group';
        }
        if (!empty($relationships)) {
            $query->with($relationships);
        }

        $results = $query->orderBy('id')->get();

        if ($request instanceof Request && $request->has('is_visible')) {
            $isVisible = boolval($request->input('is_visible'));

            // Loop through the results to filter statuses based on 'is_visible'
            $results->each(function ($group) use ($isVisible) {
                // Filter the statuses of each group based on 'is_visible'
                if (isset($group->statuses)) {
                    $group->statuses = $group->statuses->filter(function ($status) use ($isVisible) {
                        return $status->is_visible == $isVisible;  // Filter based on 'is_visible'
                    });
                }
            });
        }
        // Apply cursor pagination to fault items for each status
        if (in_array('statuses.fault_items', $with) && $request instanceof Request) {
            $nestedRelationships = [
                'workOrder.orderType',
                'workOrder.payments',
                'status.status_group',
                'workOrder.lead.client.clientable' => function ($query) {
                    $query->select('id', 'first_name', 'last_name');
                },
                'employee' => function ($query) {
                    $query->select('id', 'first_name', 'last_name', 'image');
                }
            ];

            foreach ($with as $relation) {
                if (str_starts_with($relation, 'statuses.fault_items.')) {
                    $nested = str_replace('statuses.fault_items.', '', $relation);
                    if (in_array($nested, ['employee', 'workOrder.lead.customer'])) {
                        continue;
                    }
                    $nestedRelationships[] = $nested;
                }
            }

            $mergedGroups = [];
            foreach ($results as $group) {
                if (!isset($mergedGroups[$group->name])) {
                    $mergedGroups[$group->name] = $group;
                } else {
                    $mergedGroups[$group->name]->statuses = $mergedGroups[$group->name]->statuses->concat($group->statuses);
                }
            }
            $results = collect(array_values($mergedGroups));

            $results->each(function ($group) use ($request, $nestedRelationships) {
                if (!isset($group->statuses)) {
                    $group->statuses = collect();
                    return;
                }

                $group->statuses->each(function ($status) use ($request, $nestedRelationships) {
                    $perPage = 5;
                    $statusId = $status->id;
                    $cursor = $request->input("cursor");

                    $lastFaultItemId = null;
                    if ($cursor) {
                        [$statusId, $lastFaultItemId] = explode(':', base64_decode($cursor));
                    }

                    // Fetch paginated fault items for this status
                    $faultItemsQuery = FaultItem::query()
                        ->where('status_id', $statusId);

                    if ($lastFaultItemId) {
                        $faultItemsQuery->where('id', '<', $lastFaultItemId);
                    }

                    $faultItemsQuery->with($nestedRelationships)
                        ->orderBy('id', 'desc')
                        ->limit($perPage + 1);

                    $faultItems = $faultItemsQuery->get();
                    $hasMore = $faultItems->count() > $perPage;
                    $faultItems = $faultItems->take($perPage);

                    $nextCursor = null;
                    if ($hasMore) {
                        $lastFaultItem = $faultItems->last();
                        $nextCursor = base64_encode($statusId . ':' . $lastFaultItem->id);
                    }

                    // Add summary to each work order
                    $faultItems->each(function ($faultItem) {
                        if ($faultItem->workOrder) {
                            $faultItem->workOrder->summary = WorkOrderService::orderSummary($faultItem->workOrder);
                        }
                    });

                    // Set fault items and pagination metadata
                    $status->fault_items = $faultItems;
                    $status->setRelation('fault_items', $status->fault_items);

                    $status->fault_items_pagination = [
                        'per_page' => $perPage,
                        'next_cursor' => $nextCursor,
                        'has_more' => $hasMore
                    ];
                });
            });
        }

        return $results->values();
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function () use ($data, &$statusGroup) {
           $statusGroup = self::build()->create($data);
        });
        return $statusGroup->refresh();
    }

    /**
     * @param $data
     * @param $statusGroup
     * @return mixed
     */
    public static function update($data, $statusGroup): mixed
    {
        DB::transaction(function () use ($data, $statusGroup) {
            $statusGroup->update($data);
        });
        return $statusGroup->refresh();
    }
}
