<?php

namespace App\Http\Controllers\API\V1\Staff;

use App\Http\Controllers\Controller;
use App\Http\Resources\StaffResource;
use App\Models\Staff;
use App\Http\Requests\Staff\StoreStaffRequest;
use App\Http\Requests\Staff\UpdateStaffRequest;

class StaffController extends Controller
{
    public function index()
    {
        return StaffResource::collection(Staff::paginate(15));
    }

    public function show($id)
    {
        $staff = Staff::findOrFail($id);
        return new StaffResource($staff);
    }

    public function store(StoreStaffRequest $request)
    {
        $data = $request->validated();
        $data['staff_id'] = $data['staff_id'] ?? \Illuminate\Support\Str::uuid();
        // map incoming 'role' to migration column 'role_type' if present
        if (isset($data['role'])) {
            $data['role_type'] = $data['role'];
            unset($data['role']);
        }
        // map phone -> contact_phone if present
        if (isset($data['phone'])) {
            $data['contact_phone'] = $data['phone'];
            unset($data['phone']);
        }

    // national_id is required by migration; if not provided, generate a placeholder
    $data['national_id'] = $data['national_id'] ?? 'NID'.rand(10000,99999);

        $staff = Staff::create($data);
        return (new StaffResource($staff))->response()->setStatusCode(201);
    }

    public function update(UpdateStaffRequest $request, $id)
    {
        $staff = Staff::findOrFail($id);
        $staff->update($request->validated());
        return new StaffResource($staff);
    }

    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();
        return response()->noContent();
    }
}
