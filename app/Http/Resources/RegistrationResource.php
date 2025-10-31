<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RegistrationResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'registration_id' => $this->registration_id,
            'election_id' => $this->election_id,
            'voter_id' => $this->voter_id,
            'station_id' => $this->station_id,
            'sequence_no' => $this->sequence_no,
            'registered_at_ts' => $this->registered_at_ts?->toDateTimeString(),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
