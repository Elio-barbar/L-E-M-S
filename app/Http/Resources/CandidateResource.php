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
            'dob' => $this->dob,
            'gender' => $this->gender,
            'religion_community' => $this->religion_community,
            'photo_url' => $this->photo_url,
            'education' => $this->education,
            'contact_email' => $this->contact_email,
            'phone' => $this->phone,
            'website' => $this->website,
            'status' => $this->status,
        ];
    }
}
