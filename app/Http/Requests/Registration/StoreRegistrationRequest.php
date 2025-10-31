<?php

namespace App\Http\Requests\Registration;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'election_id' => 'required|string|exists:election,election_id',
            'voter_id' => 'required|string|exists:voter,voter_id',
            'station_id' => 'required|string|exists:polling_station,station_id',
            'sequence_no' => 'nullable|integer',
            'registered_at_ts' => 'nullable|date',
        ];
    }
}
