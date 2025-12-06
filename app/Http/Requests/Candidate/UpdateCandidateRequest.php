<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $id = $this->route('id') ?? $this->route('candidate');
        return [
            'national_id' => ['sometimes','string','max:50'],
            // UPDATED: Split names into first, middle, last for AR and EN
            'first_name_ar' => ['nullable','string','max:50'],
            'middle_name_ar' => ['nullable','string','max:50'],
            'last_name_ar' => ['nullable','string','max:50'],
            'first_name_en' => ['sometimes','string','max:50'],
            'middle_name_en' => ['nullable','string','max:50'],
            'last_name_en' => ['sometimes','string','max:50'],
            'dob' => ['nullable','date'],
            'gender' => ['nullable','in:M,F,Other'],
            'religion_community' => ['nullable','string','max:60'],
            'photo_url' => ['nullable','url','max:250'],
            'education' => ['nullable','string','max:200'],
            'contact_email' => ['nullable','email','max:150'],
            'phone' => ['nullable','string','max:30'],
            'website' => ['nullable','url','max:200'],
            'status' => ['sometimes','in:Approved,Rejected,Withdrawn'],
            'user_id' => ['nullable', 'exists:user,user_id'],
        ];
    }
}
