<?php

namespace App\Http\Resources\Campaign;

use Illuminate\Http\Resources\Json\JsonResource;

class CampaignEventResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'event_id' => $this->event_id,
            'election_id' => $this->election_id,
            'subject_type' => $this->subject_type,
            'subject_id' => $this->subject_id,
            'title' => $this->title,
            'description' => $this->description,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'location' => $this->location,
            'attendees_estimated' => $this->attendees_estimated,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
