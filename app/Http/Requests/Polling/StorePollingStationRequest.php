<?php

namespace App\Http\Requests\Polling;

use Illuminate\Foundation\Http\FormRequest;

class StorePollingStationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'center_id' => 'required|string|exists:polling_center,center_id',
            'code' => 'required|string|max:20',
            'station_no' => 'required|integer',
            'capacity' => 'nullable|integer',
            'accessibility' => 'nullable|boolean',
        ];
    }
}
