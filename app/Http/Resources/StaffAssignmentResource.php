<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StaffAssignmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'assignment_id' => $this->assignment_id,
            'staff_id' => $this->staff_id,
            'station_id' => $this->station_id,
            'role' => $this->role,
            'assigned_on' => $this->assigned_on,
        ];
    }
}
