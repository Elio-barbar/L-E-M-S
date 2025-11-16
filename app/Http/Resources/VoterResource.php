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
                    'district_id' => $this->domicileDistrict->district_id,
                    'code' => $this->domicileDistrict->code,
                    'name_en' => $this->domicileDistrict->name_en,
                    'name_ar' => $this->domicileDistrict->name_ar,
                    'governorate' => $this->when(
                        $this->domicileDistrict->relationLoaded('governorate'),
                        function() {
                            return [
                                'gov_id' => $this->domicileDistrict->governorate->gov_id,
                                'code' => $this->domicileDistrict->governorate->code,
                                'name_en' => $this->domicileDistrict->governorate->name_en,
                                'name_ar' => $this->domicileDistrict->governorate->name_ar,
                            ];
                        }
                    ),
                ];
            }),
            
            'registrations' => $this->whenLoaded('registrations', function() {
                return $this->registrations->map(function($registration) {
                    return [
                        'registration_id' => $registration->registration_id,
                        'election_id' => $registration->election_id,
                        'election' => $this->when(
                            $registration->relationLoaded('election'),
                            function() use ($registration) {
                                return [
                                    'code' => $registration->election->code,
                                    'name_en' => $registration->election->name_en,
                                    'name_ar' => $registration->election->name_ar,
                                    'election_date' => optional($registration->election->election_date)->toDateString(),
                                ];
                            }
                        ),
                        'station_id' => $registration->station_id,
                        'station' => $this->when(
                            $registration->relationLoaded('station'),
                            function() use ($registration) {
                                $station = $registration->station;
                                $stationData = [
                                    'station_id' => $station->station_id,
                                    'code' => $station->code,
                                    'station_no' => $station->station_no,
                                    'capacity' => $station->capacity,
                                ];
                                
                                if ($station->relationLoaded('center')) {
                                    $center = $station->center;
                                    $stationData['center'] = [
                                        'center_id' => $center->center_id,
                                        'code' => $center->code,
                                        'name' => $center->name,
                                        'address' => $center->address,
                                        'type' => $center->type,
                                    ];
                                    
                                    if ($center->relationLoaded('district')) {
                                        $stationData['center']['district'] = [
                                            'district_id' => $center->district->district_id,
                                            'code' => $center->district->code,
                                            'name_en' => $center->district->name_en,
                                            'name_ar' => $center->district->name_ar,
                                        ];
                                    }
                                }
                                
                                return $stationData;
                            }
                        ),
                        'sequence_no' => $registration->sequence_no,
                        'is_diaspora' => $registration->is_diaspora,
                        'diaspora_country_code' => $registration->diaspora_country_code,
                        'registered_at' => optional($registration->registered_at_ts)->toDateTimeString(),
                        'voting_status' => $registration->voting_status,
                        'voting_timestamp' => optional($registration->voting_timestamp)->toDateTimeString(),
                    ];
                });
            }),
            
            'voting_eligibilities' => $this->whenLoaded('votingEligibilities', function() {
                return $this->votingEligibilities->map(function($eligibility) {
                    return [
                        'elig_id' => $eligibility->elig_id,
                        'election_id' => $eligibility->election_id,
                        'election' => $this->when(
                            $eligibility->relationLoaded('election'),
                            function() use ($eligibility) {
                                return [
                                    'code' => $eligibility->election->code,
                                    'name_en' => $eligibility->election->name_en,
                                    'name_ar' => $eligibility->election->name_ar,
                                ];
                            }
                        ),
                        'zone_id' => $eligibility->zone_id,
                        'zone' => $this->when(
                            $eligibility->relationLoaded('zone'),
                            function() use ($eligibility) {
                                return [
                                    'code' => $eligibility->zone->code,
                                    'name_en' => $eligibility->zone->name_en,
                                    'name_ar' => $eligibility->zone->name_ar,
                                    'seats_total' => $eligibility->zone->seats_total,
                                ];
                            }
                        ),
                        'district_id' => $eligibility->district_id,
                        'district' => $this->when(
                            $eligibility->relationLoaded('district'),
                            function() use ($eligibility) {
                                return [
                                    'code' => $eligibility->district->code,
                                    'name_en' => $eligibility->district->name_en,
                                    'name_ar' => $eligibility->district->name_ar,
                                ];
                            }
                        ),
                        'is_eligible' => $eligibility->is_eligible,
                        'reason' => $eligibility->reason,
                        'assigned_by_rule_version' => $eligibility->assigned_by_rule_version,
                    ];
                });
            }),
            
            'voter_opinions' => $this->whenLoaded('voterOpinions', function() {
                return $this->voterOpinions->map(function($opinion) {
                    return [
                        'opinion_id' => $opinion->opinion_id,
                        'election_id' => $opinion->election_id,
                        'election' => $this->when(
                            $opinion->relationLoaded('election'),
                            function() use ($opinion) {
                                return [
                                    'code' => $opinion->election->code,
                                    'name_en' => $opinion->election->name_en,
                                ];
                            }
                        ),
                        'subject_type' => $opinion->subject_type,
                        'subject_id' => $opinion->subject_id,
                        'subject' => $this->when(
                            $opinion->relationLoaded('subject'),
                            function() use ($opinion) {
                                $subject = $opinion->subject;
                                if (!$subject) return null;
                                
                                return [
                                    'type' => class_basename($subject),
                                    'id' => $subject->getKey(),
                                    'name_en' => $subject->name_en ?? null,
                                    'name_ar' => $subject->name_ar ?? null,
                                    'code' => $subject->code ?? null,
                                ];
                            }
                        ),
                        'sentiment' => $opinion->sentiment,
                        'survey_date' => optional($opinion->survey_date)->toDateString(),
                        'notes' => $opinion->notes,
                    ];
                });
            }),
            
            'submitted_lists' => $this->whenLoaded('submittedLists', function() {
                return $this->submittedLists->map(function($list) {
                    return [
                        'list_id' => $list->list_id,
                        'name' => $list->name,
                        'slogan' => $list->slogan,
                        'list_no' => $list->list_no,
                        'election_id' => $list->election_id,
                        'election' => $this->when(
                            $list->relationLoaded('election'),
                            function() use ($list) {
                                return [
                                    'code' => $list->election->code,
                                    'name_en' => $list->election->name_en,
                                ];
                            }
                        ),
                        'zone_id' => $list->zone_id,
                        'zone' => $this->when(
                            $list->relationLoaded('zone'),
                            function() use ($list) {
                                return [
                                    'code' => $list->zone->code,
                                    'name_en' => $list->zone->name_en,
                                    'name_ar' => $list->zone->name_ar,
                                ];
                            }
                        ),
                        'approved' => $list->approved,
                        'color' => $list->color,
                        'logo_url' => $list->logo_url,
                        'candidates_count' => $list->relationLoaded('candidates') ? $list->candidates->count() : null,
                    ];
                });
            }),
        ];
    }
}
