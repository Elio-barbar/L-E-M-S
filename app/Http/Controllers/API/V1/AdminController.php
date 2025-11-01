<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Complaint;
use App\Models\Election;
use App\Models\SystemAuditLog;
use App\Models\User;
use App\Models\Voter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use OpenApi\Attributes as OA;

/**
 * Admin Management Controller
 * 
 * Provides system administration capabilities for user, role, and permission management.
 * Restricted to Super Admin and Electoral Commission roles.
 */
class AdminController extends Controller
{
    /**
     * Get system health status
     * 
     * GET /api/v1/admin/system-health
     * 
     * @OA\Get(
     *     path="/api/v1/admin/system-health",
     *     summary="Get system health status",
     *     description="Retrieve system health metrics including database status, user counts, and audit statistics",
     *     operationId="getSystemHealth",
     *     tags={"Admin Management"},
     *     security={{"sanctum":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="System health retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="status", type="string", example="healthy"),
     *                 @OA\Property(property="timestamp", type="string", format="date-time"),
     *                 @OA\Property(property="database", type="object"),
     *                 @OA\Property(property="statistics", type="object")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized - requires Super Admin role")
     * )
     */
    public function systemHealth(): JsonResponse
    {
        $health = [
            'total_users' => User::count(),
            'total_voters' => Voter::count(),
            'total_candidates' => Candidate::count(),
            'active_elections' => Election::where('status', 'Active')->count(),
            'pending_complaints' => Complaint::where('status', 'pending')->count(),
            'system_status' => 'healthy',
        ];

        return response()->json([
            'success' => true,
            'data' => $health,
        ]);
    }

    /**
     * Get audit logs
     * 
     * GET /api/v1/admin/audit-logs
     */
    #[OA\Get(
        path: '/api/v1/admin/audit-logs',
        summary: 'Get audit logs',
        description: 'Retrieve system audit logs with optional filters for user, action, entity type, and date range',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        parameters: [
            new OA\Parameter(
                name: 'user_id',
                in: 'query',
                required: false,
                description: 'Filter by user ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'action',
                in: 'query',
                required: false,
                description: 'Filter by action type',
                schema: new OA\Schema(type: 'string', example: 'create_user')
            ),
            new OA\Parameter(
                name: 'entity_type',
                in: 'query',
                required: false,
                description: 'Filter by entity type',
                schema: new OA\Schema(type: 'string', example: 'User')
            ),
            new OA\Parameter(
                name: 'start_date',
                in: 'query',
                required: false,
                description: 'Filter logs from this date',
                schema: new OA\Schema(type: 'string', format: 'date', example: '2024-01-01')
            ),
            new OA\Parameter(
                name: 'end_date',
                in: 'query',
                required: false,
                description: 'Filter logs until this date',
                schema: new OA\Schema(type: 'string', format: 'date', example: '2024-12-31')
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                required: false,
                description: 'Number of logs per page',
                schema: new OA\Schema(type: 'integer', default: 25, example: 25)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Audit logs retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                                new OA\Property(
                                    property: 'data',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 1),
                                            new OA\Property(property: 'user_id', type: 'string', format: 'uuid'),
                                            new OA\Property(property: 'action', type: 'string', example: 'create_user'),
                                            new OA\Property(property: 'entity_type', type: 'string', example: 'User'),
                                            new OA\Property(property: 'entity_id', type: 'string', format: 'uuid'),
                                            new OA\Property(property: 'old_data', type: 'object', nullable: true),
                                            new OA\Property(property: 'new_data', type: 'object', nullable: true),
                                            new OA\Property(property: 'description', type: 'string', example: 'User created by admin'),
                                            new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                        ]
                                    )
                                ),
                                new OA\Property(property: 'per_page', type: 'integer', example: 25),
                                new OA\Property(property: 'total', type: 'integer', example: 500),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function auditLogs(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'action' => 'nullable|string',
            'entity_type' => 'nullable|string',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = SystemAuditLog::with('user');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->input('action') . '%');
        }

        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->input('entity_type'));
        }

        if ($request->filled('from_date')) {
            $query->where('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->where('created_at', '<=', $request->input('to_date'));
        }

        $logs = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 50));

        return response()->json([
            'success' => true,
            'data' => $logs,
        ]);
    }

    /**
     * Get all users
     * 
     * GET /api/v1/admin/users
     */
    #[OA\Get(
        path: '/api/v1/admin/users',
        summary: 'Get all system users',
        description: 'Retrieve a paginated list of all users with optional filters for role, status, and search query',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        parameters: [
            new OA\Parameter(
                name: 'search',
                in: 'query',
                required: false,
                description: 'Search users by name or email',
                schema: new OA\Schema(type: 'string', example: 'john.doe@example.com')
            ),
            new OA\Parameter(
                name: 'role',
                in: 'query',
                required: false,
                description: 'Filter users by role name',
                schema: new OA\Schema(type: 'string', example: 'admin')
            ),
            new OA\Parameter(
                name: 'status',
                in: 'query',
                required: false,
                description: 'Filter by verification status (verified or unverified)',
                schema: new OA\Schema(type: 'string', enum: ['verified', 'unverified'])
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                required: false,
                description: 'Number of users per page',
                schema: new OA\Schema(type: 'integer', default: 20, example: 20)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Users retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                                new OA\Property(
                                    property: 'data',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                            new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                                            new OA\Property(property: 'email', type: 'string', example: 'john@lems.gov.lb'),
                                            new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
                                            new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                            new OA\Property(
                                                property: 'roles',
                                                type: 'array',
                                                items: new OA\Items(
                                                    properties: [
                                                        new OA\Property(property: 'name', type: 'string', example: 'admin'),
                                                        new OA\Property(property: 'guard_name', type: 'string', example: 'web'),
                                                    ]
                                                )
                                            ),
                                        ]
                                    )
                                ),
                                new OA\Property(property: 'per_page', type: 'integer', example: 20),
                                new OA\Property(property: 'total', type: 'integer', example: 150),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 403, description: 'Forbidden - requires admin privileges'),
        ]
    )]
    public function getUsers(Request $request): JsonResponse
    {
        $request->validate([
            'role' => 'nullable|string',
            'search' => 'nullable|string',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = User::with(['roles', 'permissions']);

        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->input('role'));
            });
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    /**
     * Get a single user
     * 
     * GET /api/v1/admin/users/{id}
     */
    #[OA\Get(
        path: '/api/v1/admin/users/{id}',
        summary: 'Get user details',
        description: 'Retrieve detailed information for a specific user including roles and permissions',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'User ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                                new OA\Property(property: 'email', type: 'string', example: 'john@lems.gov.lb'),
                                new OA\Property(property: 'email_verified_at', type: 'string', format: 'date-time', nullable: true),
                                new OA\Property(
                                    property: 'roles',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'name', type: 'string', example: 'admin'),
                                            new OA\Property(
                                                property: 'permissions',
                                                type: 'array',
                                                items: new OA\Items(
                                                    properties: [
                                                        new OA\Property(property: 'name', type: 'string', example: 'manage-users'),
                                                    ]
                                                )
                                            ),
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'permissions',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'name', type: 'string', example: 'manage-election'),
                                        ]
                                    )
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'User not found'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function getUser(string $id): JsonResponse
    {
        $user = User::with(['roles.permissions', 'permissions'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    /**
     * Create a new user
     * 
     * POST /api/v1/admin/users
     */
    #[OA\Post(
        path: '/api/v1/admin/users',
        summary: 'Create a new user',
        description: 'Create a new system user with optional role assignments',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, example: 'john@lems.gov.lb'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'SecurePassword123!'),
                    new OA\Property(
                        property: 'roles',
                        type: 'array',
                        items: new OA\Items(type: 'string', example: 'admin'),
                        description: 'Array of role names to assign'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'User created successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string'),
                                new OA\Property(property: 'email', type: 'string'),
                                new OA\Property(
                                    property: 'roles',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'name', type: 'string'),
                                        ]
                                    )
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error - email must be unique'),
            new OA\Response(response: 500, description: 'Server error - user creation failed'),
        ]
    )]
    public function createUser(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', Password::defaults()],
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,name',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            ]);

            if ($request->has('roles')) {
                $user->assignRole($request->input('roles'));
            }

            SystemAuditLog::log(
                'create_user',
                'User',
                $user->id,
                null,
                $user->toArray(),
                'User created by admin'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User created successfully',
                'data' => $user->load('roles'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create user',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a user
     * 
     * PUT /api/v1/admin/users/{id}
     */
    #[OA\Put(
        path: '/api/v1/admin/users/{id}',
        summary: 'Update user information',
        description: 'Update user profile details. All fields are optional - only provided fields will be updated',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'User ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Jane Doe'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 255, example: 'jane@lems.gov.lb'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'NewPassword123!'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'User updated successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string'),
                                new OA\Property(property: 'email', type: 'string'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'User not found'),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error - update failed'),
        ]
    )]
    public function updateUser(Request $request, string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'password' => ['sometimes', 'required', Password::defaults()],
        ]);

        $oldData = $user->toArray();

        DB::beginTransaction();
        try {
            if ($request->has('name')) {
                $user->name = $request->input('name');
            }

            if ($request->has('email')) {
                $user->email = $request->input('email');
            }

            if ($request->has('password')) {
                $user->password = Hash::make($request->input('password'));
            }

            $user->save();

            SystemAuditLog::log(
                'update_user',
                'User',
                $user->id,
                $oldData,
                $user->toArray(),
                'User updated by admin'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'data' => $user->load('roles'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a user
     * 
     * DELETE /api/v1/admin/users/{id}
     */
    #[OA\Delete(
        path: '/api/v1/admin/users/{id}',
        summary: 'Delete a user',
        description: 'Permanently delete a user from the system. Users cannot delete their own account',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'User ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'User deleted successfully'),
                    ]
                )
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden - cannot delete own account',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'You cannot delete your own account'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'User not found'),
            new OA\Response(response: 500, description: 'Server error - deletion failed'),
        ]
    )]
    public function deleteUser(string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        // Prevent deleting yourself
        if ($user->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account',
            ], 403);
        }

        DB::beginTransaction();
        try {
            $oldData = $user->toArray();

            SystemAuditLog::log(
                'delete_user',
                'User',
                $user->id,
                $oldData,
                null,
                'User deleted by admin'
            );

            $user->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete user',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Assign roles to a user
     * 
     * POST /api/v1/admin/users/{id}/roles
     */
    #[OA\Post(
        path: '/api/v1/admin/users/{id}/roles',
        summary: 'Assign roles to user',
        description: 'Sync user roles - replaces all existing roles with the provided list',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'User ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['roles'],
                properties: [
                    new OA\Property(
                        property: 'roles',
                        type: 'array',
                        items: new OA\Items(type: 'string', example: 'admin'),
                        description: 'Array of role names to assign (existing roles will be removed)'
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Roles assigned successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Roles assigned successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(
                                    property: 'roles',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'name', type: 'string', example: 'admin'),
                                        ]
                                    )
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'User not found'),
            new OA\Response(response: 422, description: 'Validation error - invalid role name'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    public function assignRoles(Request $request, string $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,name',
        ]);

        $oldRoles = $user->roles->pluck('name')->toArray();

        DB::beginTransaction();
        try {
            $user->syncRoles($request->input('roles'));

            SystemAuditLog::log(
                'assign_roles',
                'User',
                $user->id,
                ['roles' => $oldRoles],
                ['roles' => $request->input('roles')],
                'User roles updated by admin'
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Roles assigned successfully',
                'data' => $user->load('roles'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to assign roles',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove role from a user
     * 
     * DELETE /api/v1/admin/users/{id}/roles/{role}
     */
    #[OA\Delete(
        path: '/api/v1/admin/users/{id}/roles/{role}',
        summary: 'Remove role from user',
        description: 'Remove a specific role from a user',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'User ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'role',
                in: 'path',
                required: true,
                description: 'Role name to remove',
                schema: new OA\Schema(type: 'string', example: 'Party Manager')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Role removed successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Role removed successfully'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(
                                    property: 'roles',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'name', type: 'string', example: 'admin'),
                                        ]
                                    )
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'User not found or user does not have this role'),
            new OA\Response(response: 422, description: 'Validation error - invalid role name'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    public function removeRole(string $id, string $role): JsonResponse
    {
        $user = User::findOrFail($id);

        // Verify role exists
        if (!Role::where('name', $role)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Role not found',
            ], 404);
        }

        // Check if user has the role
        if (!$user->hasRole($role)) {
            return response()->json([
                'success' => false,
                'message' => 'User does not have this role',
            ], 404);
        }

        DB::beginTransaction();
        try {
            $oldRoles = $user->roles->pluck('name')->toArray();

            $user->removeRole($role);

            SystemAuditLog::log(
                'remove_role',
                'User',
                $user->id,
                ['roles' => $oldRoles],
                ['roles' => $user->fresh()->roles->pluck('name')->toArray()],
                "Role '{$role}' removed from user by admin"
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Role removed successfully',
                'data' => $user->load('roles'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove role',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all roles
     * 
     * GET /api/v1/admin/roles
     */
    #[OA\Get(
        path: '/api/v1/admin/roles',
        summary: 'Get all roles',
        description: 'Retrieve all available system roles with their associated permissions',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Roles retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'integer', example: 1),
                                    new OA\Property(property: 'name', type: 'string', example: 'super-admin'),
                                    new OA\Property(property: 'guard_name', type: 'string', example: 'web'),
                                    new OA\Property(
                                        property: 'permissions',
                                        type: 'array',
                                        items: new OA\Items(
                                            properties: [
                                                new OA\Property(property: 'id', type: 'integer'),
                                                new OA\Property(property: 'name', type: 'string', example: 'manage-users'),
                                            ]
                                        )
                                    ),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function getRoles(): JsonResponse
    {
        $roles = Role::with('permissions')->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $roles,
        ]);
    }

    /**
     * Get role details with permissions
     */
    public function getRoleDetails(string $id): JsonResponse
    {
        $role = Role::with('permissions')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $role,
        ]);
    }

    /**
     * Get all permissions
     * 
     * GET /api/v1/admin/permissions
     */
    #[OA\Get(
        path: '/api/v1/admin/permissions',
        summary: 'Get all permissions',
        description: 'Retrieve all available system permissions, returned both as a flat list and grouped by category',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Permissions retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'all',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer', example: 1),
                                            new OA\Property(property: 'name', type: 'string', example: 'election.view'),
                                            new OA\Property(property: 'guard_name', type: 'string', example: 'web'),
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'grouped',
                                    type: 'object',
                                    description: 'Permissions grouped by category prefix (e.g., election, voter, admin)',
                                    example: ['election' => ['election.view', 'election.create'], 'voter' => ['voter.view', 'voter.create']]
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function getPermissions(): JsonResponse
    {
        $permissions = Permission::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $permissions,
        ]);
    }

    /**
     * Get system statistics
     * 
     * GET /api/v1/admin/statistics
     */
    #[OA\Get(
        path: '/api/v1/admin/statistics',
        summary: 'Get system statistics',
        description: 'Retrieve comprehensive system statistics including user counts, audit logs, roles, and permissions',
        security: [['sanctum' => []]],
        tags: ['Admin'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Statistics retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'users',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'total', type: 'integer', example: 150),
                                        new OA\Property(property: 'active', type: 'integer', example: 120, description: 'Users with verified email'),
                                        new OA\Property(
                                            property: 'by_role',
                                            type: 'object',
                                            example: ['admin' => 5, 'staff' => 30, 'observer' => 50]
                                        ),
                                    ]
                                ),
                                new OA\Property(
                                    property: 'audit_logs',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'total', type: 'integer', example: 5000),
                                        new OA\Property(property: 'last_24h', type: 'integer', example: 250),
                                        new OA\Property(property: 'last_week', type: 'integer', example: 1800),
                                    ]
                                ),
                                new OA\Property(
                                    property: 'system',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'roles', type: 'integer', example: 8),
                                        new OA\Property(property: 'permissions', type: 'integer', example: 45),
                                    ]
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function getStatistics(): JsonResponse
    {
        $stats = [
            'users' => [
                'total' => User::count(),
                'active' => User::whereNotNull('email_verified_at')->count(),
                'by_role' => DB::table('model_has_roles')
                    ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                    ->select('roles.name', DB::raw('count(*) as count'))
                    ->groupBy('roles.name')
                    ->pluck('count', 'name')
                    ->toArray(),
            ],
            'audit_logs' => [
                'total' => SystemAuditLog::count(),
                'last_24h' => SystemAuditLog::where('created_at', '>=', now()->subDay())->count(),
                'last_week' => SystemAuditLog::where('created_at', '>=', now()->subWeek())->count(),
            ],
            'system' => [
                'roles' => Role::count(),
                'permissions' => Permission::count(),
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Check database connectivity and health
     */
    protected function checkDatabaseHealth(): array
    {
        try {
            DB::connection()->getPdo();
            $tableCount = count(DB::select('SELECT name FROM sqlite_master WHERE type="table"'));
            
            return [
                'status' => 'connected',
                'tables' => $tableCount,
                'driver' => config('database.default'),
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'disconnected',
                'error' => $e->getMessage(),
            ];
        }
    }
}
