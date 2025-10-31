<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'national_id' => 'required|string|max:20',
            'full_name' => 'required|string|max:150',
            'role' => 'required|string|max:50',
            'phone' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:150',
        ];
    }
}
