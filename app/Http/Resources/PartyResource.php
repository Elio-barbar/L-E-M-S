<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PartyResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'party_id' => $this->party_id,
            'name' => $this->name,
            'acronym' => $this->acronym,
            'registration_no' => $this->registration_no,
            'founded_on' => $this->founded_on,
            'leader' => $this->leader,
            'ideology' => $this->ideology,
            'hq_address' => $this->hq_address,
            'logo_url' => $this->logo_url,
            'website' => $this->website,
            
            // Relationships
            'candidates' => $this->whenLoaded('candidates', function() {
                return $this->candidates->map(function($candidate) {
                    return [
                        'candidate_id' => $candidate->candidate_id,
                        'full_name_en' => $candidate->full_name_en,
                        'full_name_ar' => $candidate->full_name_ar,
                        'photo_url' => $candidate->photo_url,
                        'status' => $candidate->status,
                        'gender' => $candidate->gender,
                        'religion_community' => $candidate->religion_community,
                    ];
                });
            }),

            'lists' => $this->whenLoaded('lists', function() {
                return $this->lists->map(function($list) {
                    return [
                        'list_id' => $list->list_id,
                        'name' => $list->name,
                        'list_no' => $list->list_no,
                        'slogan' => $list->slogan,
                    ];
                });
            }, function() {
                // Fallback: Derive lists from candidates if candidates are loaded
                if ($this->relationLoaded('candidates')) {
                    $lists = collect();
                    foreach ($this->candidates as $candidate) {
                        if ($candidate->relationLoaded('lists')) {
                            foreach ($candidate->lists as $list) {
                                $lists->push($list);
                            }
                        }
                    }
                    return $lists->unique('list_id')->map(function($list) {
                        return [
                            'list_id' => $list->list_id,
                            'name' => $list->name,
                            'list_no' => $list->list_no,
                            'slogan' => $list->slogan,
                        ];
                    })->values();
                }
                return [];
            }),
            
            'alliances' => $this->whenLoaded('alliances', function() {
                return $this->alliances->map(function($alliance) {
                    return [
                        'alliance_id' => $alliance->alliance_id,
                        'name' => $alliance->name,
                        'role' => $alliance->pivot->role,
                        'start_on' => $alliance->pivot->start_on,
                        'end_on' => $alliance->pivot->end_on,
                    ];
                });
            }),
        ];
    }
}
