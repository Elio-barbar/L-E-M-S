<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VoterResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'voter_id' => $this->voter_id,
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
            'dob' => optional($this->dob)->toDateString(),
            'gender' => $this->gender,
            'religion_community' => $this->religion_community,
            'domicile_district_id' => $this->domicile_district_id,
            'domicile_district' => $this->whenLoaded('domicileDistrict'),
            'disability' => $this->disability,
            'preferred_lang' => $this->preferred_lang,
            'phone' => $this->phone,
            'details' => $this->details,
        ];
    }
}
