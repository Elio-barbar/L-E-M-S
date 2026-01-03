<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DelegateAccreditationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'acc_id' => $this->acc_id,
            'delegate_name' => $this->user ? ($this->user->first_name_en . ' ' . $this->user->last_name_en) : 'Unknown',
            'party_id' => $this->user ? $this->user->party_id : null,
            'election_id' => $this->election_id,
            'list_id' => $this->list_id,
            'station_id' => $this->station_id,
            'issuing_auth' => $this->issuing_auth,
            'badge_no' => $this->badge_no,
            'valid_from' => $this->valid_from,
            'valid_to' => $this->valid_to,
            'station' => $this->whenLoaded('station'),
            'user' => $this->whenLoaded('user'),
        ];
    }
}
