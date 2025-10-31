<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VoterOpinionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->opinion_id,
            'voter_id' => $this->voter_id,
            'party_id' => $this->party_id,
            'user_id' => $this->user_id,
            'sentiment' => $this->sentiment,
            'notes' => $this->notes,
            'survey_date' => $this->survey_date ? \Illuminate\Support\Carbon::parse($this->survey_date)->toDateString() : null,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
