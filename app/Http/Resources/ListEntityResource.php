<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ListEntityResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->list_id,
            'election_id' => $this->election_id,
            'zone_id' => $this->zone_id,
            'name' => $this->name,
            'slogan' => $this->slogan,
            'list_no' => $this->list_no,
            'submitting_agent_voter_id' => $this->submitting_agent_voter_id,
            'deposit_receipt_no' => $this->deposit_receipt_no,
            'approved' => (bool) $this->approved,
            'color' => $this->color,
            'logo_url' => $this->logo_url,
            
            // Relationships (only included when loaded)
            'candidates' => $this->whenLoaded('candidates', function() {
                return $this->candidates->map(function($candidate) {
                    return [
                        'id' => $candidate->candidate_id,
                        'full_name_en' => $candidate->full_name_en,
                        'full_name_ar' => $candidate->full_name_ar,
                        'religion_community' => $candidate->religion_community,
                        'photo_url' => $candidate->photo_url,
                        'status' => $candidate->status,
                        'order_on_list' => $candidate->pivot->order_on_list,
                        'eligibility_checked' => $candidate->pivot->eligibility_checked,
                    ];
                });
            }),
            
            'election' => $this->whenLoaded('election', function() {
                return [
                    'id' => $this->election->election_id,
                    'name' => $this->election->name,
                    'type' => $this->election->type,
                    'election_date' => $this->election->election_date?->toDateString(),
                    'status' => $this->election->status,
                ];
            }),
            
            'zone' => $this->whenLoaded('zone', function() {
                return [
                    'id' => $this->zone->zone_id,
                    'name' => $this->zone->name,
                    'code' => $this->zone->code,
                ];
            }),
            
            'submitting_agent' => $this->whenLoaded('submittingAgent', function() {
                return [
                    'id' => $this->submittingAgent->voter_id,
                    'full_name_en' => $this->submittingAgent->full_name_en,
                    'full_name_ar' => $this->submittingAgent->full_name_ar,
                    'phone' => $this->submittingAgent->phone,
                ];
            }),
        ];
    }
}
