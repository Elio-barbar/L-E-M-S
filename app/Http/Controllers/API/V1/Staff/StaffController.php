<?php

namespace App\Http\Controllers\API\V1\Staff;

use App\Http\Controllers\Controller;
use App\Http\Resources\StaffResource;
use App\Models\Staff;
use App\Http\Requests\Staff\StoreStaffRequest;
use App\Http\Requests\Staff\UpdateStaffRequest;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Staff', description: 'Electoral staff management')]
class StaffController extends Controller
{
    #[OA\Get(
        path: '/api/v1/staff',
        summary: 'List staff members',
        description: 'Retrieve paginated list of electoral staff members',
        security: [['sanctum' => []]],
        tags: ['Staff'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'Page number',
                schema: new OA\Schema(type: 'integer', default: 1, example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Staff list retrieved successfully',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'staff_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'full_name', type: 'string', example: 'Ahmed Hassan'),
                            new OA\Property(property: 'national_id', type: 'string', example: 'NID12345'),
                            new OA\Property(property: 'role_type', type: 'string', example: 'supervisor'),
                            new OA\Property(property: 'contact_phone', type: 'string', example: '+96171234567'),
                            new OA\Property(property: 'contact_email', type: 'string', example: 'ahmed@lems.gov.lb'),
                        ]
                    )
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function index()
    {
        return StaffResource::collection(Staff::paginate(15));
    }

    #[OA\Get(
        path: '/api/v1/staff/{id}',
        summary: 'Get staff member details',
        description: 'Retrieve details for a specific staff member',
        security: [['sanctum' => []]],
        tags: ['Staff'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Staff ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Staff details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'staff_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'full_name', type: 'string'),
                        new OA\Property(property: 'national_id', type: 'string'),
                        new OA\Property(property: 'role_type', type: 'string'),
                        new OA\Property(property: 'contact_phone', type: 'string'),
                        new OA\Property(property: 'contact_email', type: 'string'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Staff member not found'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function show($id)
    {
        $staff = Staff::findOrFail($id);
        return new StaffResource($staff);
    }

    #[OA\Get(
        path: '/api/v1/staff/me',
        summary: 'Get current staff profile',
        description: 'Retrieve profile and assignment details for the currently authenticated staff member',
        security: [['sanctum' => []]],
        tags: ['Staff'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Profile retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'object')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Staff profile not found for current user'),
        ]
    )]
    public function me()
    {
        $user = Auth::user();
        // Use the staff_id from the user table if available, otherwise fallback to searching by user_id in staff table
        // The user table now has staff_id which is the source of truth for the link
        if ($user->staff_id) {
            $staff = Staff::where('staff_id', $user->staff_id)
                ->with(['staffAssignments.station.center.district.governorate'])
                ->firstOrFail();
        } else {
            // Fallback for legacy or if staff_id not yet synced on user
            $staff = Staff::where('user_id', $user->user_id)
                ->with(['staffAssignments.station.center.district.governorate'])
                ->firstOrFail();
        }
        
        return new StaffResource($staff);
    }

    #[OA\Post(
        path: '/api/v1/staff',
        summary: 'Create staff member',
        description: 'Register a new electoral staff member with auto-generated staff ID',
        security: [['sanctum' => []]],
        tags: ['Staff'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['full_name', 'role'],
                properties: [
                    new OA\Property(property: 'full_name', type: 'string', maxLength: 255, example: 'Ahmed Hassan'),
                    new OA\Property(property: 'national_id', type: 'string', nullable: true, description: 'Auto-generated if not provided'),
                    new OA\Property(property: 'role', type: 'string', example: 'supervisor', description: 'Mapped to role_type'),
                    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '+96171234567', description: 'Mapped to contact_phone'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', nullable: true, example: 'ahmed@lems.gov.lb'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Staff member created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'staff_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'full_name', type: 'string'),
                        new OA\Property(property: 'role_type', type: 'string'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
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

        // Sync staff_id to user table
        if (!empty($data['user_id'])) {
            $user = \App\Models\User::find($data['user_id']);
            if ($user) {
                $user->update(['staff_id' => $staff->staff_id]);
            }
        }

        return (new StaffResource($staff))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/api/v1/staff/{id}',
        summary: 'Update staff member',
        description: 'Update staff member information',
        security: [['sanctum' => []]],
        tags: ['Staff'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Staff ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'full_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'role_type', type: 'string'),
                    new OA\Property(property: 'contact_phone', type: 'string'),
                    new OA\Property(property: 'contact_email', type: 'string', format: 'email'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Staff member updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'staff_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'full_name', type: 'string'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Staff member not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(UpdateStaffRequest $request, $id)
    {
        $staff = Staff::findOrFail($id);
        $oldUserId = $staff->user_id;

        $staff->update($request->validated());

        $newUserId = $staff->user_id;

        if ($oldUserId !== $newUserId) {
            // Remove from old user
            if ($oldUserId) {
                $oldUser = \App\Models\User::find($oldUserId);
                if ($oldUser) {
                    $oldUser->update(['staff_id' => null]);
                }
            }
            // Add to new user
            if ($newUserId) {
                $newUser = \App\Models\User::find($newUserId);
                if ($newUser) {
                    $newUser->update(['staff_id' => $staff->staff_id]);
                }
            }
        }

        return new StaffResource($staff);
    }

    #[OA\Delete(
        path: '/api/v1/staff/{id}',
        summary: 'Delete staff member',
        description: 'Remove a staff member from the system',
        security: [['sanctum' => []]],
        tags: ['Staff'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Staff ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Staff member deleted successfully'
            ),
            new OA\Response(response: 404, description: 'Staff member not found'),
        ]
    )]
    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();
        return response()->noContent();
    }
}
