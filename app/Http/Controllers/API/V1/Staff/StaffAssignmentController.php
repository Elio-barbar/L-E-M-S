<?php

namespace App\Http\Controllers\API\V1\Staff;

use App\Http\Controllers\Controller;
use App\Http\Resources\StaffAssignmentResource;
use App\Models\StaffAssignment;
use App\Http\Requests\Staff\StoreStaffAssignmentRequest;
use App\Http\Requests\Staff\UpdateStaffAssignmentRequest;

class StaffAssignmentController extends Controller
{
    public function index()
    {
        return StaffAssignmentResource::collection(StaffAssignment::paginate(15));
    }

    public function show($id)
    {
        $assign = StaffAssignment::findOrFail($id);
        return new StaffAssignmentResource($assign);
    }

    public function store(StoreStaffAssignmentRequest $request)
    {
        $data = $request->validated();
        $data['staff_asg_id'] = $data['staff_asg_id'] ?? \Illuminate\Support\Str::uuid();
        // map duty/shift timestamps directly (factory provides those keys)
        $assign = StaffAssignment::create($data);
        return (new StaffAssignmentResource($assign))->response()->setStatusCode(201);
    }

    public function update(UpdateStaffAssignmentRequest $request, $id)
    {
        $assign = StaffAssignment::findOrFail($id);
        $assign->update($request->validated());
        return new StaffAssignmentResource($assign);
    }

    public function destroy($id)
    {
        $assign = StaffAssignment::findOrFail($id);
        $assign->delete();
        return response()->noContent();
    }
}
