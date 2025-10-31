<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class StoreStaffAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'election_id' => 'required|string|exists:election,election_id',
            'staff_id' => 'required|string|exists:staff,staff_id',
            'station_id' => 'required|string|exists:polling_station,station_id',
            // use 'duty' to match migration and factory (Opening|Voting|Counting|IT|Security)
            'duty' => 'required|string|in:Opening,Voting,Counting,IT,Security',
            'shift_start_ts' => 'nullable|date',
            'shift_end_ts' => 'nullable|date',
        ];
    }
}
