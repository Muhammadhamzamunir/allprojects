<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'recipients' => $this->recipients->pluck('id')->toArray(),
            'notifiable' => $this->notifiable,
            'message' => $this->message,
            'is_read' => (bool) $this->pivot->is_read,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
