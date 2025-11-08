<?php

namespace App\Http\Requests\Voter;

use Illuminate\Foundation\Http\FormRequest;

class StoreVoterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'national_id' => 'required|string|max:50|unique:voter,national_id',
            // UPDATED: Split names into first, middle, last for AR and EN
            'first_name_ar' => 'nullable|string|max:50',
            'middle_name_ar' => 'nullable|string|max:50',
            'last_name_ar' => 'nullable|string|max:50',
            'first_name_en' => 'required|string|max:50',
            'middle_name_en' => 'nullable|string|max:50',
            'last_name_en' => 'required|string|max:50',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:M,F,Other',
            'religion_community' => 'nullable|string|max:60',
            'domicile_district_id' => 'nullable|exists:district,district_id',
            'disability' => 'nullable|boolean',
            'preferred_lang' => 'nullable|in:ar,en,fr',
            'phone' => 'nullable|string|max:40',
            'details' => 'nullable|string',
        ];
    }
}
