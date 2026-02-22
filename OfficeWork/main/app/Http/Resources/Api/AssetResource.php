<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Resources\Json\JsonResource;

class AssetResource extends JsonResource
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        $fault_items = $this->fault_items;
        return [
            'id' => $this->id,
            'fault_items' => $fault_items,
            'serial_number' => $fault_items->first()?->serial_number,
            'directories' => $fault_items->first()?->registry_breadcrumbs,
            'client' => $this->client,
            'location' => $fault_items->first()?->location_catalog,
            'business' =>  $this->business,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
