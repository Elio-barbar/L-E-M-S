<?php

namespace App\Http\Requests\Registration;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'station_id' => 'sometimes|string|exists:polling_station,station_id',
            'sequence_no' => 'nullable|integer',
            'registered_at_ts' => 'nullable|date',
        ];
    }
}
