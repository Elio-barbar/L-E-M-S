<?php

namespace App\Http\Controllers\API\V1\Registration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Registration\StoreRegistrationRequest;
use App\Http\Requests\Registration\UpdateRegistrationRequest;
use App\Http\Resources\RegistrationResource;
use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Registrations', description: 'Voter registration management')]
class RegistrationController extends Controller
{
    #[OA\Get(
        path: '/api/v1/registrations',
        summary: 'List voter registrations',
        description: 'Retrieve paginated list of voter registrations with voter details',
        security: [['sanctum' => []]],
        tags: ['Registrations'],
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
                description: 'Registrations retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'registration_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'registration_date', type: 'string', format: 'date'),
                                    new OA\Property(property: 'status', type: 'string', example: 'approved'),
                                    new OA\Property(property: 'voter', type: 'object'),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $query = Registration::with(['voter']);

        if ($request->has('station_id')) {
            $query->where('station_id', $request->station_id);
        }

        if ($request->has('voter_name')) {
            $name = $request->voter_name;
            $query->whereHas('voter', function ($q) use ($name) {
                $q->where('first_name_en', 'like', "%{$name}%")
                  ->orWhere('last_name_en', 'like', "%{$name}%")
                  ->orWhere('first_name_ar', 'like', "%{$name}%")
                  ->orWhere('last_name_ar', 'like', "%{$name}%");
            });
        }

        $regs = $query->paginate(50);
        return response()->json(['success' => true, 'data' => RegistrationResource::collection($regs)]);
    }

    public function markVoted(Request $request, string $id): JsonResponse
    {
        $registration = Registration::findOrFail($id);
        
        $registration->update([
            'voting_status' => 'VOTED',
            'voting_timestamp' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Voter marked as voted successfully',
            'data' => new RegistrationResource($registration)
        ]);
    }

    #[OA\Get(
        path: '/api/v1/registrations/{id}',
        summary: 'Get registration details',
        description: 'Retrieve details for a specific voter registration',
        security: [['sanctum' => []]],
        tags: ['Registrations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Registration ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Registration details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'registration_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'registration_date', type: 'string', format: 'date'),
                                new OA\Property(property: 'status', type: 'string'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Registration not found'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function show($id): JsonResponse
    {
        $reg = Registration::findOrFail($id);
        return response()->json(['success' => true, 'data' => new RegistrationResource($reg)]);
    }

    #[OA\Post(
        path: '/api/v1/registrations',
        summary: 'Create voter registration',
        description: 'Register a new voter with auto-generated registration ID',
        security: [['sanctum' => []]],
        tags: ['Registrations'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['voter_id', 'registration_date'],
                properties: [
                    new OA\Property(property: 'voter_id', type: 'string', format: 'uuid', description: 'Voter UUID'),
                    new OA\Property(property: 'registration_date', type: 'string', format: 'date', example: '2024-03-01'),
                    new OA\Property(property: 'status', type: 'string', example: 'pending', description: 'Registration status'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Registration created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 403, description: 'Forbidden - requires create permission'),
        ]
    )]
    public function store(StoreRegistrationRequest $request): JsonResponse
    {
        $this->authorize('create', Registration::class);

        $data = $request->validated();
        $data['registration_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $reg = Registration::create($data);

        return response()->json(['success' => true, 'data' => new RegistrationResource($reg)], 201);
    }

    #[OA\Put(
        path: '/api/v1/registrations/{id}',
        summary: 'Update voter registration',
        description: 'Update registration details with policy authorization',
        security: [['sanctum' => []]],
        tags: ['Registrations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Registration ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'registration_date', type: 'string', format: 'date'),
                    new OA\Property(property: 'status', type: 'string', example: 'approved'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Registration updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Registration not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires update permission'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(UpdateRegistrationRequest $request, $id): JsonResponse
    {
        $reg = Registration::findOrFail($id);
        $this->authorize('update', $reg);

        $reg->update($request->validated());

        return response()->json(['success' => true, 'data' => new RegistrationResource($reg)]);
    }

    #[OA\Delete(
        path: '/api/v1/registrations/{id}',
        summary: 'Delete voter registration',
        description: 'Remove a voter registration from the system',
        security: [['sanctum' => []]],
        tags: ['Registrations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Registration ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Registration deleted successfully'
            ),
            new OA\Response(response: 404, description: 'Registration not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires delete permission'),
        ]
    )]
    public function destroy($id): JsonResponse
    {
        $reg = Registration::findOrFail($id);
        $this->authorize('delete', $reg);
        $reg->delete();
        return response()->json(['success' => true], 204);
    }
}
