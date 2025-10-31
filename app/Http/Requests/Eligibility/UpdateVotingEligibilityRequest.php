<?php

namespace App\Http\Requests\Eligibility;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVotingEligibilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_eligible' => 'sometimes|boolean',
            'reason' => 'nullable|string',
            'assigned_by_rule_version' => 'nullable|string|max:30',
        ];
    }
}
