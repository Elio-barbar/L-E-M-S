<?php

namespace App\Http\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCampaignMaterialRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'subject_type' => 'sometimes|string',
            'subject_id' => 'sometimes|string',
            'type' => 'sometimes|string',
            'url_or_hash' => 'sometimes|string',
            'approved' => 'sometimes|boolean',
        ];
    }
}
