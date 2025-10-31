<?php

namespace App\Http\Requests\Eligibility;

use Illuminate\Foundation\Http\FormRequest;

class StoreVotingEligibilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'election_id' => 'required|string|exists:election,election_id',
            'voter_id' => 'required|string|exists:voter,voter_id',
            'zone_id' => 'required|string|exists:electoral_zone,zone_id',
            'district_id' => 'required|string|exists:district,district_id',
            'is_eligible' => 'required|boolean',
            'reason' => 'nullable|string',
            'assigned_by_rule_version' => 'nullable|string|max:30',
        ];
    }
}
