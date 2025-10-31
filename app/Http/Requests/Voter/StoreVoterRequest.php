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
            'full_name_ar' => 'required|string|max:150',
            'full_name_en' => 'nullable|string|max:150',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:M,F,Other',
            'phone' => 'nullable|string|max:40',
        ];
    }
}
