<?php

namespace App\Http\Controllers\API\V1\Polling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Polling\StorePollingCenterRequest;
use App\Http\Requests\Polling\UpdatePollingCenterRequest;
use App\Http\Resources\PollingCenterResource;
use App\Models\PollingCenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Polling Centers',
    description: 'Polling center (location/building) management - parent facilities that house multiple polling stations'
)]
class PollingCenterController extends Controller
{
    #[OA\Get(
        path: '/api/v1/centers',
        summary: 'List all polling centers',
        description: 'Retrieve paginated list of polling centers (schools, municipal buildings, etc.) that house multiple polling stations',
        security: [['sanctum' => []]],
        tags: ['Polling Centers'],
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
                description: 'Polling centers retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'center_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'center_name', type: 'string', example: 'Beirut Central School'),
                                    new OA\Property(property: 'address', type: 'string', example: 'Hamra Street, Beirut'),
                                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'total_stations', type: 'integer', example: 8),
                                    new OA\Property(property: 'capacity', type: 'integer', example: 6000)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $centers = PollingCenter::paginate(25);
        return response()->json(['success' => true, 'data' => PollingCenterResource::collection($centers)]);
    }

    #[OA\Get(
        path: '/api/v1/centers/{id}',
        summary: 'Get polling center details',
        description: 'Retrieve detailed information for a specific polling center including all associated polling stations',
        security: [['sanctum' => []]],
        tags: ['Polling Centers'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Polling center UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Polling center details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'center_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'center_name', type: 'string', example: 'Beirut Central School'),
                                new OA\Property(property: 'address', type: 'string', example: 'Hamra Street, Beirut'),
                                new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'total_stations', type: 'integer', example: 8),
                                new OA\Property(property: 'capacity', type: 'integer', example: 6000),
                                new OA\Property(property: 'accessibility_features', type: 'string', example: 'wheelchair accessible, parking available')
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Polling center not found')
        ]
    )]
    public function show($id): JsonResponse
    {
        $center = PollingCenter::findOrFail($id);
        return response()->json(['success' => true, 'data' => new PollingCenterResource($center)]);
    }

    #[OA\Post(
        path: '/api/v1/centers',
        summary: 'Create new polling center',
        description: 'Register a new polling center facility (center_id auto-generated)',
        security: [['sanctum' => []]],
        tags: ['Polling Centers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['center_name', 'address', 'electoral_zone_id', 'capacity'],
                properties: [
                    new OA\Property(property: 'center_name', type: 'string', example: 'Beirut Central School'),
                    new OA\Property(property: 'address', type: 'string', example: 'Hamra Street, Beirut'),
                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid', description: 'Electoral zone UUID'),
                    new OA\Property(property: 'capacity', type: 'integer', example: 6000, description: 'Total voter capacity'),
                    new OA\Property(property: 'accessibility_features', type: 'string', nullable: true, example: 'wheelchair accessible, parking available')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Polling center created successfully (center_id auto-generated)',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'center_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'center_name', type: 'string', example: 'Beirut Central School'),
                                new OA\Property(property: 'address', type: 'string', example: 'Hamra Street, Beirut')
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions (requires Election Manager or Admin role)'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(StorePollingCenterRequest $request): JsonResponse
    {
        $this->authorize('create', PollingCenter::class);

        $data = $request->validated();
        $data['center_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $center = PollingCenter::create($data);
        return response()->json(['success' => true, 'data' => new PollingCenterResource($center)], 201);
    }

    #[OA\Put(
        path: '/api/v1/centers/{id}',
        summary: 'Update polling center',
        description: 'Update polling center information (address, capacity, accessibility features)',
        security: [['sanctum' => []]],
        tags: ['Polling Centers'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Polling center UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'center_name', type: 'string', example: 'Beirut Central School'),
                    new OA\Property(property: 'address', type: 'string', example: 'Hamra Street, Beirut'),
                    new OA\Property(property: 'capacity', type: 'integer', example: 7000),
                    new OA\Property(property: 'accessibility_features', type: 'string', example: 'wheelchair accessible, parking, ramp entrance')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Polling center updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'center_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'center_name', type: 'string', example: 'Beirut Central School'),
                                new OA\Property(property: 'capacity', type: 'integer', example: 7000)
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 404, description: 'Polling center not found'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function update(UpdatePollingCenterRequest $request, $id): JsonResponse
    {
        $center = PollingCenter::findOrFail($id);
        $this->authorize('update', $center);

        $center->update($request->validated());
        return response()->json(['success' => true, 'data' => new PollingCenterResource($center)]);
    }

    #[OA\Delete(
        path: '/api/v1/centers/{id}',
        summary: 'Delete polling center',
        description: 'Permanently remove polling center record (Warning: This will affect all associated polling stations)',
        security: [['sanctum' => []]],
        tags: ['Polling Centers'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Polling center UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Polling center deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true)
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 404, description: 'Polling center not found')
        ]
    )]
    public function destroy($id): JsonResponse
    {
        $center = PollingCenter::findOrFail($id);
        $this->authorize('delete', $center);
        $center->delete();
        return response()->json(['success' => true], 204);
    }

    /**
     * Get complete polling center information with all relationships
     */
    public function showFull(string $id): JsonResponse
    {
        $center = PollingCenter::with(['district', 'pollingStations'])
            ->findOrFail($id);
        
        return response()->json([
            'success' => true, 
            'data' => new PollingCenterResource($center)
        ]);
    }
}
