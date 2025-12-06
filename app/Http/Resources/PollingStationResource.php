<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PollingCenterResource;

class PollingStationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'station_id' => $this->station_id,
            'center_id' => $this->center_id,
            'center_name' => $this->center ? $this->center->name_en : null, // Added center name
            'code' => $this->code,
            'station_no' => $this->station_no,
            'capacity' => $this->capacity,
            'accessibility' => (bool) $this->accessibility,
            'center' => new PollingCenterResource($this->whenLoaded('center')),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
