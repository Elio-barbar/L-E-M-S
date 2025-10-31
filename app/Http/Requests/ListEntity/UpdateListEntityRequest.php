<?php

namespace App\Http\Requests\ListEntity;

use Illuminate\Foundation\Http\FormRequest;

class UpdateListEntityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes','string','max:150'],
            'slogan' => ['nullable','string','max:200'],
            'list_no' => ['nullable','integer'],
            'party_id' => ['nullable','string','max:36'],
            'alliance_id' => ['nullable','string','max:36'],
            'approved' => ['nullable','boolean'],
        ];
    }
}
