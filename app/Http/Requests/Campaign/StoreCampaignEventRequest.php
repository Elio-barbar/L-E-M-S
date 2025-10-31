<?php

namespace App\Http\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignEventRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'election_id' => 'required|exists:election,election_id',
            'subject_type' => 'required|string',
            'subject_id' => 'required|string',
            'title' => 'required|string',
            'description' => 'sometimes|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after_or_equal:start_time',
            'location' => 'sometimes|string',
            'attendees_estimated' => 'sometimes|integer',
        ];
    }
}
