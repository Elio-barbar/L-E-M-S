<?php

namespace App\Http\Requests\Polling;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePollingStationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'center_id' => 'sometimes|string|exists:polling_center,center_id',
            'code' => 'sometimes|string|max:20',
            'station_no' => 'sometimes|integer',
            'capacity' => 'nullable|integer',
            'accessibility' => 'nullable|boolean',
        ];
    }
}
