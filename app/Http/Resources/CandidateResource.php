<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CandidateResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'candidate_id' => $this->candidate_id,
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
            
            // Flattened IDs for easier frontend binding
            'party_id' => $this->whenLoaded('parties', function() {
                $current = $this->parties->where('pivot.end_date', null)->first();
                return $current ? $current->party_id : ($this->parties->first()?->party_id);
            }),
            'list_id' => $this->whenLoaded('lists', function() {
                return $this->lists->first()?->list_id;
            }),

            // Relationships (only included when loaded)
            'parties' => $this->whenLoaded('parties', function() {
                return $this->parties->map(function($party) {
                    return [
                        'id' => $party->party_id,
                        'name' => $party->name,
                        'acronym' => $party->acronym,
                        'logo_url' => $party->logo_url,
                        'website' => $party->website,
                        'start_date' => $party->pivot->start_date,
                        'end_date' => $party->pivot->end_date,
                        'is_current' => is_null($party->pivot->end_date),
                    ];
                });
            }),
            
            'lists' => $this->whenLoaded('lists', function() {
                return $this->lists->map(function($list) {
                    return [
                        'id' => $list->list_id,
                        'name' => $list->name,
                        'list_no' => $list->list_no,
                        'order_on_list' => $list->pivot->order_on_list,
                        'eligibility_checked' => $list->pivot->eligibility_checked,
                    ];
                });
            }),
        ];
    }
}
