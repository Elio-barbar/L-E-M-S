<?php

namespace App\Http\Requests\Polling;

use Illuminate\Foundation\Http\FormRequest;

class StorePollingCenterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'district_id' => 'required|string|exists:district,district_id',
            'code' => 'required|string|max:20|unique:polling_center,code',
            'name' => 'required|string|max:150',
            'address' => 'nullable|string',
            'geo_lat' => 'nullable|numeric',
            'geo_lng' => 'nullable|numeric',
            'type' => 'nullable|in:Local,Diaspora,SpecialNeeds',
            'capacity' => 'nullable|integer',
            'contact_phone' => 'nullable|string|max:30',
        ];
    }
}
