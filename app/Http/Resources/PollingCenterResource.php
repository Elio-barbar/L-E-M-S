<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PollingCenterResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'center_id' => $this->center_id,
            'district_id' => $this->district_id,
            'code' => $this->code,
            'name' => $this->name,
            'address' => $this->address,
            'geo_lat' => $this->geo_lat,
            'geo_lng' => $this->geo_lng,
            'type' => $this->type,
            'capacity' => $this->capacity,
            'contact_phone' => $this->contact_phone,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
