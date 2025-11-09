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
            
            // Relationships (only included when loaded)
            'district' => $this->whenLoaded('district', function() {
                return [
                    'id' => $this->district->district_id,
                    'name_en' => $this->district->name_en,
                    'name_ar' => $this->district->name_ar,
                    'code' => $this->district->code,
                ];
            }),
            
            'polling_stations' => $this->whenLoaded('pollingStations', function() {
                return $this->pollingStations->map(function($station) {
                    return [
                        'id' => $station->station_id,
                        'code' => $station->code,
                        'station_no' => $station->station_no,
                        'capacity' => $station->capacity,
                        'accessibility' => $station->accessibility,
                    ];
                });
            }),
        ];
    }
}
