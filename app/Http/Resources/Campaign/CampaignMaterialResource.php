<?php

namespace App\Http\Resources\Campaign;

use Illuminate\Http\Resources\Json\JsonResource;

class CampaignMaterialResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'material_id' => $this->material_id,
            'election_id' => $this->election_id,
            'subject_type' => $this->subject_type,
            'subject_id' => $this->subject_id,
            'type' => $this->type,
            'url_or_hash' => $this->url_or_hash,
            'approved' => (bool) $this->approved,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
