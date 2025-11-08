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
            'national_id' => 'required|string|max:20|unique:staff,national_id',
            'user_id' => 'nullable|exists:user,user_id',
            // UPDATED: Split names into first, middle, last for AR and EN
            'first_name_ar' => 'nullable|string|max:50',
            'middle_name_ar' => 'nullable|string|max:50',
            'last_name_ar' => 'nullable|string|max:50',
            'first_name_en' => 'required|string|max:50',
            'middle_name_en' => 'nullable|string|max:50',
            'last_name_en' => 'required|string|max:50',
            'role_type' => 'required|in:Manager,Clerk,Security,IT',
            'contact_phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
        ];
    }
}
