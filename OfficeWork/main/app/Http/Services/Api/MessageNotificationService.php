<?php

namespace App\Http\Services\Api;

use App\Facades\Helper;
use App\Http\Services\Core\EventService;
use App\Models\Api\MessageNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MessageNotificationService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return MessageNotification::query();
    }

    /**
     * @return MessageNotificationService
     */
    public static function query(): MessageNotificationService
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
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
       DB::transaction(function () use ($data, &$messageNotification) {
           $messageNotification =  self::build()->create($data);
           self::syncEntityEventMapping($messageNotification);
       });

       return $messageNotification->refresh();
    }

    /**
     * @param $data
     * @param $messageNotification
     * @return mixed
     */
    public static function update($data, $messageNotification): mixed
    {
        DB::transaction(function () use ($data, $messageNotification) {
            $messageNotification->update($data);
            self::syncEntityEventMapping($messageNotification);
        });

        return $messageNotification->refresh();
    }

    /**
     * @param $messageNotification
     * @return void
     */
    public static function delete($messageNotification): void
    {
        $metadata = $messageNotification->metadata;
        $status = isset($metadata['status']['name']) && !empty($metadata['status']['name']) ? $metadata['status']['name'] : null;

        $entityMappers = EntityEventMappingService::build()
            ->where([
                ['entity_type', $metadata['entity']],
                ['event_name', $metadata['event']],
            ])
            ->when(!is_null($status), function ($query) use ($status){
                return $query->whereRaw('actions IS NOT NULL AND JSON_TYPE(actions) = "OBJECT" AND
                 JSON_CONTAINS_PATH(actions, "one", "$.notification.conditions.status")
                 AND JSON_UNQUOTE(JSON_EXTRACT(actions, "$.notification.conditions.status")) = ?', [$status]
                );
            })->get();
        foreach ($entityMappers as $entityMapper) {
            $entityMapper->delete();
        }

        $messageNotification->delete();
    }

    /**
     * @param $data
     * @return void
     * @throws \Exception
     */
    public static function send($data): void
    {
        $entity = null;
        $status = null;
        $workOrder = null;
        switch ($data['entity']) {
            case 'quote':
                $entity = CustomerQuoteService::query()->find($data['entity_id']);
                if (is_null($entity)) {
                    throw new \Exception('Entity not found');
                }
                $status = $entity->status;
                $workOrder = $entity->workOrder;
                break;
            case 'invoice':
                $entity = InvoiceService::build()->find($data['entity_id']);
                if (is_null($entity)) {
                    throw new \Exception('Entity not found');
                }
                $status = $entity->status;
                $workOrder = $entity->work_order;
                break;
            default:
                throw new \Exception('Invalid entity type');
        }

        $faultItem = $workOrder->faultItems->first();

        $businessEmailSettings = EmailSettingService::build()->first();
        if (!$businessEmailSettings) {
            throw new \Exception('Please configure email settings before sending emails.');
        }

        EventService::dispatch($data['entity'], 'send_document', [
            'recipient' => $workOrder->lead?->client?->clientable?->email,
            'status' => $status->name,
            'business' => business(),
            'entity' => $workOrder,
            'customer' => $workOrder->lead?->client?->clientable,
            'item' => $faultItem,
            'quote' => $faultItem?->quote,
            'customer_quote' => $data['entity'] === 'quote' ? $entity : null,
            'invoice' => $data['entity'] === 'invoice' ? $entity : null,
        ]);

        Helper::Log($workOrder, 'log', [
            "created_by" => Auth::user(),
            "description" => 'sent '.ucwords($data['entity']).' '.$entity->uid.' to customer'
        ]);
    }

    /**
     * @param $messageNotification
     * @return void
     */
    public static function syncEntityEventMapping($messageNotification): void
    {
        $metadata = $messageNotification->metadata;
        $status = isset($metadata['status']['name']) && !empty($metadata['status']['name']) ? $metadata['status']['name'] : null;
        $mappingData = [
            'entity_type' => $metadata['entity'] ?? '',
            'event_name' => $metadata['event'] ?? '',
            'inputs' => [
                'status' => $metadata['status'] ?? null
            ],
            'actions' => [
                'notification' => [
                    'configurable' => [
                        'template' => $messageNotification->template->html,
                        'channels' => $metadata['send_as'] ?? '',
                        'recipient' => 'string',
                        'subject' => $messageNotification->template->metadata['subject'] ?? '',
                    ],
                    'conditions' => isset($metadata['status']['name']) && !empty($metadata['status']['name'])
                        ? ['status' => $metadata['status']['name']]
                        : [],
                ],
            ],
        ];

        $entityMapper = EntityEventMappingService::build()
            ->where([
                ['entity_type', $mappingData['entity_type']],
                ['event_name', $mappingData['event_name']],
            ])
            ->when(!is_null($status), function ($query) use ($status){
                return $query->whereRaw('actions IS NOT NULL AND JSON_TYPE(actions) = "OBJECT" AND
                 JSON_CONTAINS_PATH(actions, "one", "$.notification.conditions.status")
                 AND JSON_UNQUOTE(JSON_EXTRACT(actions, "$.notification.conditions.status")) = ?', [$status]
                );
            })->first();

        if ($entityMapper) {
            EntityEventMappingService::update($mappingData, $entityMapper);
        } else {
            EntityEventMappingService::create($mappingData);
        }
    }
}
