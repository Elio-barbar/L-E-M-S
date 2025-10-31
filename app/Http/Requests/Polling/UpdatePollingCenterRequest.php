<?php

namespace App\Http\Requests\Polling;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePollingCenterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'district_id' => 'sometimes|string|exists:district,district_id',
            'code' => 'sometimes|string|max:20|unique:polling_center,code,'.$id.',center_id',
            'name' => 'sometimes|string|max:150',
            'address' => 'nullable|string',
            'geo_lat' => 'nullable|numeric',
            'geo_lng' => 'nullable|numeric',
            'type' => 'nullable|in:Local,Diaspora,SpecialNeeds',
            'capacity' => 'nullable|integer',
            'contact_phone' => 'nullable|string|max:30',
        ];
    }
}
