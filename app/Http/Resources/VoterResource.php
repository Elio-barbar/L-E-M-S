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
            'full_name_ar' => $this->full_name_ar,
            'full_name_en' => $this->full_name_en,
            'dob' => optional($this->dob)->toDateString(),
            'gender' => $this->gender,
            'phone' => $this->phone,
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
