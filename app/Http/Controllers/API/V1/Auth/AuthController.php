<?php

namespace App\Http\Controllers\API\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Authentication',
    description: 'User authentication and authorization endpoints'
)]
class AuthController extends Controller
{
    #[OA\Post(
        path: '/api/v1/register',
        summary: 'Register a new user',
        description: 'Creates a new user account with Voter role and returns an authentication token',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password', 'password_confirmation'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 150, example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john.doe@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'password123'),
                    new OA\Property(property: 'password_confirmation', type: 'string', format: 'password', example: 'password123')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User registered successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'token', type: 'string', example: '1|abcdef123456...'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                                new OA\Property(property: 'email', type: 'string', example: 'john.doe@example.com'),
                                new OA\Property(property: 'status', type: 'string', example: 'Active'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:150',
            'last_name' => 'required|string|max:150',
            'email' => 'required|email|unique:user,email',
            'password' => 'required|string|min:8|confirmed',
            'phone_number' => 'nullable|string|max:20',
        ]);

        // Generate UUID for user_id
        $userId = Str::uuid()->toString();

        // Insert into custom user table
        DB::table('user')->insert([
            'user_id' => $userId,
            'username' => $data['email'], // Use email as username
            'password_hash' => Hash::make($data['password']),
            'first_name_en' => $data['first_name'],
            'middle_name_en' => null,
            'last_name_en' => $data['last_name'],
            'email' => $data['email'],
            'phone' => $data['phone_number'] ?? null,
            'status' => 'Active',
        ]);

        // Assign VOTER role (code: VOTER)
        $voterRole = DB::table('role')->where('code', 'VOTER')->first();
        if ($voterRole) {
            DB::table('role_assignment')->insert([
                'role_asg_id' => Str::uuid()->toString(),
                'user_id' => $userId,
                'role_id' => $voterRole->role_id,
                'start_ts' => now(),
                'end_ts' => null,
            ]);
        }

        // Get the created user for token generation
        $user = User::where('user_id', $userId)->first();
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true, 
            'token' => $token, 
            'data' => [
                'user_id' => $userId,
                'email' => $data['email'],
                'name' => $data['first_name'] . ' ' . $data['last_name'],
                'status' => 'Active'
            ]
        ], 201);
    }

    #[OA\Post(
        path: '/api/v1/login',
        summary: 'User login',
        description: 'Authenticates a user and returns an access token with permissions',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john.doe@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login successful',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'token', type: 'string', example: '2|abcdef123456...'),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                                new OA\Property(property: 'email', type: 'string', example: 'john.doe@example.com'),
                                new OA\Property(property: 'status', type: 'string', example: 'Active'),
                                new OA\Property(property: 'last_login_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'last_login_ip', type: 'string', example: '192.168.1.1')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 403, description: 'User account is not active'),
            new OA\Response(response: 422, description: 'Invalid credentials')
        ]
    )]
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $data['email'])->first();

        // The project stores password hashes in `password_hash` column on the custom `user` table
        if (!$user || !Hash::check($data['password'], $user->password_hash)) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are incorrect.']]);
        }

        if ($user->status !== 'Active') {
            return response()->json(['success' => false, 'message' => 'User not active'], 403);
        }

        // Create token (no abilities needed for basic auth)
        $token = $user->createToken('auth-token')->plainTextToken;

        // Load roles relationship before returning
        $user->load('roles');

        return response()->json(['success' => true, 'token' => $token, 'data' => $user]);
    }

    #[OA\Get(
        path: '/api/v1/me',
        summary: 'Get current user profile',
        description: 'Returns authenticated user information with roles and permissions',
        security: [['sanctum' => []]],
        tags: ['Authentication'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User profile retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'name', type: 'string', example: 'John Doe'),
                                new OA\Property(property: 'email', type: 'string', example: 'john.doe@example.com'),
                                new OA\Property(property: 'status', type: 'string', example: 'Active'),
                                new OA\Property(
                                    property: 'roles',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer'),
                                            new OA\Property(property: 'name', type: 'string', example: 'Voter')
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'permissions',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'id', type: 'integer'),
                                            new OA\Property(property: 'name', type: 'string', example: 'view-election')
                                        ]
                                    )
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load('roles'); // Load custom roles relationship
        
        return response()->json(['success' => true, 'data' => $user]);
    }

    #[OA\Post(
        path: '/api/v1/logout',
        summary: 'User logout',
        description: 'Revokes the current access token',
        security: [['sanctum' => []]],
        tags: ['Authentication'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Logout successful',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Logged out')
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['success' => true, 'message' => 'Logged out']);
    }
}
