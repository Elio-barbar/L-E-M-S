<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\StaffAssignmentResource;

class StaffResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'staff_id' => $this->staff_id,
            'national_id' => $this->national_id,
            'user_id' => $this->user_id,
            // Full names using model accessors
            'full_name_ar' => $this->full_name_ar,
            'full_name_en' => $this->full_name_en,
            // Individual name fields (optional - for forms that need them)
            'first_name_ar' => $this->first_name_ar,
            'middle_name_ar' => $this->middle_name_ar,
            'last_name_ar' => $this->last_name_ar,
            'first_name_en' => $this->first_name_en,
            'middle_name_en' => $this->middle_name_en,
            'last_name_en' => $this->last_name_en,
            'role_type' => $this->role_type,
            'contact_phone' => $this->contact_phone,
            'email' => $this->email,
            'user' => $this->whenLoaded('user'),
            'assignments' => StaffAssignmentResource::collection($this->whenLoaded('staffAssignments')),
            // Convenience field for frontend: get the first station_id if available
            // This helps when the frontend expects a single active station for the staff member
            'station_id' => $this->whenLoaded('staffAssignments', function () {
                return $this->staffAssignments->first()?->station_id;
            }),
        ];
    }
}
