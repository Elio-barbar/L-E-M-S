<?php

namespace App\Http\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignMaterialRequest extends FormRequest
{
    public function authorize()
    {
        // any authenticated user may create materials; route middleware enforces auth
        return auth()->check();
    }

    public function rules()
    {
        return [
            'election_id' => 'required|exists:election,election_id',
            'subject_type' => 'required|string',
            'subject_id' => 'required|string',
            'type' => 'required|string',
            'url_or_hash' => 'required|string',
            'approved' => 'sometimes|boolean',
        ];
    }
}
