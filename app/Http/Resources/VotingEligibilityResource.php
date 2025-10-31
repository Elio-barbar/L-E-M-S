<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VotingEligibilityResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'elig_id' => $this->elig_id,
            'election_id' => $this->election_id,
            'voter_id' => $this->voter_id,
            'zone_id' => $this->zone_id,
            'district_id' => $this->district_id,
            'is_eligible' => (bool) $this->is_eligible,
            'reason' => $this->reason,
            'assigned_by_rule_version' => $this->assigned_by_rule_version,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
