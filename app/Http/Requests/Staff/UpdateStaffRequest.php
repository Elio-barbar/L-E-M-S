<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => 'sometimes|required|string|max:150',
            'role' => 'sometimes|required|string|max:50',
            'phone' => 'nullable|string|max:40',
            'email' => 'nullable|email|max:150',
        ];
    }
}
