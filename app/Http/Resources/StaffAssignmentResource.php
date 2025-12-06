<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\PollingStationResource;
use App\Http\Resources\ElectionResource;

class StaffAssignmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'staff_asg_id' => $this->staff_asg_id,
            'election_id' => $this->election_id,
            'station_id' => $this->station_id,
            'staff_id' => $this->staff_id,
            'duty' => $this->duty,
            'shift_start_ts' => $this->shift_start_ts,
            'shift_end_ts' => $this->shift_end_ts,
            'station' => new PollingStationResource($this->whenLoaded('station')),
            'election' => new ElectionResource($this->whenLoaded('election')),
        ];
    }
}
