<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class StaffResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'staff_id' => $this->staff_id,
            'national_id' => $this->national_id,
            'full_name' => $this->full_name,
            'role' => $this->role_type,
            'phone' => $this->contact_phone,
            'email' => $this->email,
        ];
    }
}
