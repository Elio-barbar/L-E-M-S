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
            'full_name_ar' => ['sometimes','string','max:150'],
            'full_name_en' => ['nullable','string','max:150'],
            'dob' => ['nullable','date'],
            'gender' => ['nullable','in:M,F,Other'],
            'contact_email' => ['nullable','email','max:150'],
        ];
    }
}
