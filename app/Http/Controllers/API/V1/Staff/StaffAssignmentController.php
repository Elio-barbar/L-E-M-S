<?php

namespace App\Http\Controllers\API\V1\Staff;

use App\Http\Controllers\Controller;
use App\Http\Resources\StaffAssignmentResource;
use App\Models\StaffAssignment;
use App\Http\Requests\Staff\StoreStaffAssignmentRequest;
use App\Http\Requests\Staff\UpdateStaffAssignmentRequest;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Staff Assignments',
    description: 'Electoral staff duty assignment and shift scheduling for polling stations'
)]
class StaffAssignmentController extends Controller
{
    #[OA\Get(
        path: '/api/v1/assignments',
        summary: 'List all staff assignments',
        description: 'Retrieve paginated list of staff duty assignments with polling station and shift details',
        security: [['sanctum' => []]],
        tags: ['Staff Assignments'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'Page number',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Staff assignments retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'staff_asg_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'staff_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'staff_name', type: 'string', example: 'Mohammad Ali'),
                                    new OA\Property(property: 'polling_station_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'station_name', type: 'string', example: 'BEI-01-001'),
                                    new OA\Property(property: 'duty', type: 'string', example: 'Registration Officer'),
                                    new OA\Property(property: 'shift_start', type: 'string', format: 'datetime', example: '2022-05-15 06:00:00'),
                                    new OA\Property(property: 'shift_end', type: 'string', format: 'datetime', example: '2022-05-15 20:00:00')
                                ],
                                type: 'object'
                            )
                        ),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'per_page', type: 'integer', example: 15),
                        new OA\Property(property: 'total', type: 'integer', example: 450)
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function index()
    {
        return StaffAssignmentResource::collection(StaffAssignment::paginate(15));
    }

    #[OA\Get(
        path: '/api/v1/assignments/{id}',
        summary: 'Get staff assignment details',
        description: 'Retrieve detailed information for a specific staff assignment including duty and shift times',
        security: [['sanctum' => []]],
        tags: ['Staff Assignments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Staff assignment UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Staff assignment details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'staff_asg_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'staff_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'polling_station_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'duty', type: 'string', example: 'Ballot Box Officer'),
                        new OA\Property(property: 'shift_start', type: 'string', format: 'datetime', example: '2022-05-15 06:00:00'),
                        new OA\Property(property: 'shift_end', type: 'string', format: 'datetime', example: '2022-05-15 20:00:00')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Staff assignment not found')
        ]
    )]
    public function show($id)
    {
        $assign = StaffAssignment::findOrFail($id);
        return new StaffAssignmentResource($assign);
    }

    #[OA\Post(
        path: '/api/v1/assignments',
        summary: 'Create new staff assignment',
        description: 'Assign electoral staff member to polling station duty with shift schedule (staff_asg_id auto-generated)',
        security: [['sanctum' => []]],
        tags: ['Staff Assignments'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['staff_id', 'polling_station_id', 'duty', 'shift_start', 'shift_end'],
                properties: [
                    new OA\Property(property: 'staff_id', type: 'string', format: 'uuid', description: 'Staff member UUID'),
                    new OA\Property(property: 'polling_station_id', type: 'string', format: 'uuid', description: 'Polling station UUID'),
                    new OA\Property(property: 'duty', type: 'string', example: 'Registration Officer', description: 'Role/duty type (e.g., Registration Officer, Ballot Box Officer, ID Checker)'),
                    new OA\Property(property: 'shift_start', type: 'string', format: 'datetime', example: '2022-05-15 06:00:00'),
                    new OA\Property(property: 'shift_end', type: 'string', format: 'datetime', example: '2022-05-15 20:00:00')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Staff assignment created successfully (staff_asg_id auto-generated)',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'staff_asg_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'staff_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'polling_station_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'duty', type: 'string', example: 'Registration Officer')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions (requires Election Manager or Admin role)'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(StoreStaffAssignmentRequest $request)
    {
        $data = $request->validated();
        $data['staff_asg_id'] = $data['staff_asg_id'] ?? \Illuminate\Support\Str::uuid();
        // map duty/shift timestamps directly (factory provides those keys)
        $assign = StaffAssignment::create($data);
        return (new StaffAssignmentResource($assign))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/api/v1/assignments/{id}',
        summary: 'Update staff assignment',
        description: 'Update staff assignment details (duty, shift times, or reassign to different station)',
        security: [['sanctum' => []]],
        tags: ['Staff Assignments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Staff assignment UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'polling_station_id', type: 'string', format: 'uuid', description: 'Reassign to different station'),
                    new OA\Property(property: 'duty', type: 'string', example: 'Ballot Box Officer'),
                    new OA\Property(property: 'shift_start', type: 'string', format: 'datetime', example: '2022-05-15 07:00:00'),
                    new OA\Property(property: 'shift_end', type: 'string', format: 'datetime', example: '2022-05-15 19:00:00')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Staff assignment updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'staff_asg_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'duty', type: 'string', example: 'Ballot Box Officer'),
                        new OA\Property(property: 'shift_start', type: 'string', format: 'datetime', example: '2022-05-15 07:00:00')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 404, description: 'Staff assignment not found'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function update(UpdateStaffAssignmentRequest $request, $id)
    {
        $assign = StaffAssignment::findOrFail($id);
        $assign->update($request->validated());
        return new StaffAssignmentResource($assign);
    }

    #[OA\Delete(
        path: '/api/v1/assignments/{id}',
        summary: 'Delete staff assignment',
        description: 'Remove staff assignment (staff member remains in system but is unassigned from this duty)',
        security: [['sanctum' => []]],
        tags: ['Staff Assignments'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Staff assignment UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(response: 204, description: 'Staff assignment deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 404, description: 'Staff assignment not found')
        ]
    )]
    public function destroy($id)
    {
        $assign = StaffAssignment::findOrFail($id);
        $assign->delete();
        return response()->noContent();
    }
}
