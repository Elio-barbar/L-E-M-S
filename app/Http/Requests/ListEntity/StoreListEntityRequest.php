<?php

namespace App\Http\Requests\ListEntity;

use Illuminate\Foundation\Http\FormRequest;

class StoreListEntityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'election_id' => ['required','string','max:36'],
            'zone_id' => ['required','string','max:36'],
            'name' => ['required','string','max:150'],
            'slogan' => ['nullable','string','max:200'],
            'list_no' => ['nullable','integer'],
            'party_id' => ['nullable','string','max:36'],
            'alliance_id' => ['nullable','string','max:36'],
            'submitting_agent_name' => ['nullable','string','max:150'],
            'deposit_receipt_no' => ['nullable','string','max:50'],
        ];
    }
}
