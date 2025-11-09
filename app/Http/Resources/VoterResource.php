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
            'disability' => $this->disability,
            'preferred_lang' => $this->preferred_lang,
            'phone' => $this->phone,
            'details' => $this->details,
            
            // Relationships (only included when loaded)
            'domicile_district' => $this->whenLoaded('domicileDistrict', function() {
                return [
                    'id' => $this->domicileDistrict->district_id,
                    'name_en' => $this->domicileDistrict->name_en,
                    'name_ar' => $this->domicileDistrict->name_ar,
                    'code' => $this->domicileDistrict->code,
                ];
            }),
            
            'registrations' => $this->whenLoaded('registrations', function() {
                return $this->registrations->map(function($registration) {
                    return [
                        'id' => $registration->registration_id,
                        'election_id' => $registration->election_id,
                        'station_id' => $registration->station_id,
                        'registration_date' => $registration->registration_date,
                        'status' => $registration->status,
                    ];
                });
            }),
            
            'voting_eligibilities' => $this->whenLoaded('votingEligibilities', function() {
                return $this->votingEligibilities->map(function($eligibility) {
                    return [
                        'id' => $eligibility->eligibility_id,
                        'election_id' => $eligibility->election_id,
                        'zone_id' => $eligibility->zone_id,
                        'is_eligible' => $eligibility->is_eligible,
                        'reason_if_not' => $eligibility->reason_if_not,
                    ];
                });
            }),
            
            'voter_opinions' => $this->whenLoaded('voterOpinions', function() {
                return $this->voterOpinions->map(function($opinion) {
                    return [
                        'id' => $opinion->opinion_id,
                        'election_id' => $opinion->election_id,
                        'sentiment' => $opinion->sentiment,
                        'likelihood_to_vote' => $opinion->likelihood_to_vote,
                        'recorded_on' => $opinion->recorded_on,
                    ];
                });
            }),
        ];
    }
}
