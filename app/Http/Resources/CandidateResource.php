<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CandidateResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->candidate_id,
            'national_id' => $this->national_id,
            'full_name_ar' => $this->full_name_ar,
            'full_name_en' => $this->full_name_en,
            'dob' => $this->dob,
            'gender' => $this->gender,
            'contact_email' => $this->contact_email,
            'status' => $this->status,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
