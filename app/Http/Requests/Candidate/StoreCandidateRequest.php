<?php

namespace App\Http\Requests\Candidate;

use Illuminate\Foundation\Http\FormRequest;

class StoreCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'national_id' => ['required','string','max:50','unique:candidate,national_id'],
            'full_name_ar' => ['required','string','max:150'],
            'full_name_en' => ['nullable','string','max:150'],
            'dob' => ['nullable','date'],
            'gender' => ['nullable','in:M,F,Other'],
            'contact_email' => ['nullable','email','max:150'],
        ];
    }
}
