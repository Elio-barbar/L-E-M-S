<?php

namespace App\Http\Controllers\API\V1\ListEntity;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListEntity\StoreListEntityRequest;
use App\Http\Requests\ListEntity\UpdateListEntityRequest;
use App\Http\Resources\ListEntityResource;
use App\Models\ListEntity;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Electoral Lists', description: 'Electoral list/alliance management for Lebanese proportional representation')]
class ListEntityController extends Controller
{
    #[OA\Get(
        path: '/api/v1/list-entities',
        summary: 'List electoral lists',
        description: 'Retrieve paginated list of electoral lists and alliances participating in elections',
        security: [['sanctum' => []]],
        tags: ['Electoral Lists'],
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
                description: 'Electoral lists retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'list_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'list_name', type: 'string', example: 'National Unity List'),
                                    new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'registration_status', type: 'string', example: 'approved'),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function index(): JsonResponse
    {
        $items = ListEntity::paginate(25);
        return response()->json(['success' => true, 'data' => ListEntityResource::collection($items)]);
    }

    #[OA\Get(
        path: '/api/v1/list-entities/{id}',
        summary: 'Get electoral list details',
        description: 'Retrieve details for a specific electoral list including candidates and alliance information',
        security: [['sanctum' => []]],
        tags: ['Electoral Lists'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'List ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Electoral list details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'list_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'list_name', type: 'string'),
                                new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'registration_status', type: 'string'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Electoral list not found'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function show(string $id): JsonResponse
    {
        $item = ListEntity::with(['candidates', 'election', 'zone', 'submittingAgent'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => new ListEntityResource($item)]);
    }

    #[OA\Post(
        path: '/api/v1/list-entities',
        summary: 'Create electoral list',
        description: 'Register a new electoral list for an election with auto-generated list ID',
        security: [['sanctum' => []]],
        tags: ['Electoral Lists'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['list_name', 'election_id', 'electoral_zone_id'],
                properties: [
                    new OA\Property(property: 'list_name', type: 'string', maxLength: 255, example: 'National Unity List'),
                    new OA\Property(property: 'election_id', type: 'string', format: 'uuid', description: 'Election UUID'),
                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid', description: 'Electoral zone UUID'),
                    new OA\Property(property: 'registration_status', type: 'string', example: 'pending', description: 'Registration approval status'),
                    new OA\Property(property: 'lead_candidate_id', type: 'string', format: 'uuid', nullable: true, description: 'Lead candidate UUID'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Electoral list created successfully',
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
    public function store(StoreListEntityRequest $request): JsonResponse
    {
        $this->authorize('create', ListEntity::class);
        $data = $request->validated();
        $data['list_id'] = (string) Str::uuid();

        $item = ListEntity::create($data);
        return response()->json(['success' => true, 'data' => new ListEntityResource($item)], 201);
    }

    #[OA\Put(
        path: '/api/v1/list-entities/{id}',
        summary: 'Update electoral list',
        description: 'Update electoral list information with policy authorization',
        security: [['sanctum' => []]],
        tags: ['Electoral Lists'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'List ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'list_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'registration_status', type: 'string', example: 'approved'),
                    new OA\Property(property: 'lead_candidate_id', type: 'string', format: 'uuid', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Electoral list updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Electoral list not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires update permission'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(UpdateListEntityRequest $request, string $id): JsonResponse
    {
        $item = ListEntity::findOrFail($id);
        $this->authorize('update', $item);
        $item->update($request->validated());
        return response()->json(['success' => true, 'data' => new ListEntityResource($item)]);
    }

    #[OA\Delete(
        path: '/api/v1/list-entities/{id}',
        summary: 'Delete electoral list',
        description: 'Remove an electoral list from the system',
        security: [['sanctum' => []]],
        tags: ['Electoral Lists'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'List ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Electoral list deleted successfully'
            ),
            new OA\Response(response: 404, description: 'Electoral list not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires delete permission'),
        ]
    )]
    public function destroy(string $id): JsonResponse
    {
        $item = ListEntity::findOrFail($id);
        $this->authorize('delete', $item);
        $item->delete();
        return response()->json(['success' => true], 204);
    }

    /**
     * Get complete list information with all relationships
     */
    public function showFull(string $id): JsonResponse
    {
        $list = ListEntity::with(['candidates', 'election', 'zone', 'submittingAgent'])
            ->findOrFail($id);
        
        return response()->json([
            'success' => true, 
            'data' => new ListEntityResource($list)
        ]);
    }
}
