<?php

namespace App\Http\Requests\DelegateAccreditation;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDelegateAccreditationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'list_id' => 'nullable|string|exists:list,list_id',
            'issuing_auth' => 'nullable|string|max:120',
            'badge_no' => 'nullable|string|max:40|unique:delegate_accreditation,badge_no',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after_or_equal:valid_from',
        ];
    }
}
