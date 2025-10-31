<?php

namespace App\Http\Requests\Election;

use Illuminate\Foundation\Http\FormRequest;

class StoreElectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Authorization will be enforced in controller via policy/roles
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:30|unique:election,code',
            'name' => 'required|string|max:150',
            'type' => 'required|in:Parliamentary,By‑Election,Referendum',
            'election_date' => 'nullable|date',
            'start_time' => 'nullable|date_format:H:i:s',
            'end_time' => 'nullable|date_format:H:i:s',
        ];
    }
}
