<?php

namespace App\Http\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'election_id' => ['required','string','exists:election,election_id'],
            'donor_id' => ['required','string','exists:donor,donor_id'],
            'amount' => ['required','numeric','min:0.01'],
            'currency' => ['required','string','size:3'],
            'method' => ['required','in:Cash,Bank,Online,InKind'],
            'date_received' => ['nullable','date'],
            'is_anonymous' => ['boolean'],
            'compliance_status' => ['nullable','in:Pending,Compliant,Breach'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $subjectProvided = collect([$this->input('candidate_id'), $this->input('list_id'), $this->input('party_id')])->filter()->count();
            if ($subjectProvided > 1) {
                $validator->errors()->add('subject', 'Exactly one of candidate_id, list_id or party_id may be provided.');
            }
        });
    }
}
