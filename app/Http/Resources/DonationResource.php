<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DonationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'donation_id' => $this->donation_id,
            'election_id' => $this->election_id,
            'donor_id' => $this->donor_id,
            'candidate_id' => $this->candidate_id,
            'list_id' => $this->list_id,
            'party_id' => $this->party_id,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'method' => $this->method,
            'date_received' => $this->date_received,
            'is_anonymous' => (bool) $this->is_anonymous,
            'compliance_status' => $this->compliance_status,
            'notes' => $this->notes,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
