<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ListResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'list_id' => $this->list_id,
            'name' => $this->name,
            'slogan' => $this->slogan,
            'list_no' => $this->list_no,
            'color' => $this->color,
            'logo_url' => $this->logo_url,
            'deposit_receipt_no' => $this->deposit_receipt_no,
            'approved' => (bool) $this->approved,
            'zone' => $this->whenLoaded('zone', function() {
                return [
                    'zone_id' => $this->zone->zone_id,
                    'name_en' => $this->zone->name_en,
                    'name_ar' => $this->zone->name_ar,
                    'code' => $this->zone->code,
                    'seats_total' => $this->zone->seats_total,
                ];
            }),
            'candidates' => CandidateResource::collection($this->whenLoaded('candidates')),
            'candidates_count' => $this->whenLoaded('candidates', function() {
                return $this->candidates->count();
            }),
        ];
    }
}
