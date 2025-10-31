<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ElectionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->election_id,
            'code' => $this->code,
            'name' => $this->name,
            'type' => $this->type,
            'election_date' => $this->election_date ? $this->election_date->toDateString() : null,
            'status' => $this->status,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
