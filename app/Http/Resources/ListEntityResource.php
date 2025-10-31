<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ListEntityResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->list_id,
            'election_id' => $this->election_id,
            'zone_id' => $this->zone_id,
            'name' => $this->name,
            'slogan' => $this->slogan,
            'list_no' => $this->list_no,
            'party_id' => $this->party_id,
            'alliance_id' => $this->alliance_id,
            'approved' => (bool) $this->approved,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
