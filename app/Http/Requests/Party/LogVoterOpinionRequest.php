<?php

namespace App\Http\Requests\Party;

use Illuminate\Foundation\Http\FormRequest;

class LogVoterOpinionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // additional authorization handled in controller/policy
        return true;
    }

    public function rules(): array
    {
        return [
            'election_id' => 'required|exists:election,election_id',
            'sentiment' => 'required|in:With,Against,Neutral,Unknown',
            'notes' => 'nullable|string',
            'survey_date' => 'required|date',
        ];
    }
}
