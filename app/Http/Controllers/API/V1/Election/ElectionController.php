<?php

namespace App\Http\Controllers\API\V1\Election;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Election;
use App\Http\Resources\ElectionResource;
use App\Http\Resources\ListResource;
use App\Http\Requests\Election\StoreElectionRequest;
use App\Http\Requests\Election\UpdateElectionRequest;
use Illuminate\Support\Facades\Gate;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Elections',
    description: 'CRUD operations for managing Lebanese elections'
)]
class ElectionController extends Controller
{
    #[OA\Get(
        path: '/api/v1/elections',
        summary: 'List all elections',
        description: 'Returns a paginated list of all elections in the system',
        security: [['sanctum' => []]],
        tags: ['Elections'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                description: 'Page number for pagination',
                required: false,
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Elections retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'name', type: 'string', example: '2022 Parliamentary Elections'),
                                    new OA\Property(property: 'type', type: 'string', enum: ['Parliamentary', 'Presidential', 'Municipal'], example: 'Parliamentary'),
                                    new OA\Property(property: 'election_date', type: 'string', format: 'date', example: '2022-05-15'),
                                    new OA\Property(property: 'status', type: 'string', enum: ['Draft', 'Active', 'Completed', 'Cancelled'], example: 'Completed'),
                                    new OA\Property(property: 'decree_no', type: 'string', example: 'DECREE-2022-001'),
                                    new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                    new OA\Property(property: 'updated_at', type: 'string', format: 'date-time')
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $elections = Election::paginate(15);

        return response()->json(['success' => true, 'data' => ElectionResource::collection($elections)]);
    }

    #[OA\Get(
        path: '/api/v1/elections/{id}',
        summary: 'Get election details',
        description: 'Returns detailed information for a specific election',
        security: [['sanctum' => []]],
        tags: ['Elections'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Election UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Election details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string', example: '2022 Parliamentary Elections'),
                                new OA\Property(property: 'type', type: 'string', example: 'Parliamentary'),
                                new OA\Property(property: 'election_date', type: 'string', format: 'date', example: '2022-05-15'),
                                new OA\Property(property: 'status', type: 'string', example: 'Completed'),
                                new OA\Property(property: 'decree_no', type: 'string', example: 'DECREE-2022-001'),
                                new OA\Property(property: 'description', type: 'string'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Election not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function show(string $id): JsonResponse
    {
        $election = Election::with([
            'phases',
            'lists.zone',
            'lists.candidates.parties'
        ])->findOrFail($id);
        
        // Add statistics
        $statistics = $election->getStatistics();

        $data = new ElectionResource($election);
        $responseData = $data->toArray(request());
        $responseData['statistics'] = $statistics;
        $responseData['phases'] = $election->phases;
        $responseData['lists'] = ListResource::collection($election->lists);
        
        // Get all zones for this election
        $zones = $statistics['constituencies'];
        $responseData['constituencies'] = $zones;

        return response()->json(['success' => true, 'data' => $responseData]);
    }

    #[OA\Post(
        path: '/api/v1/elections',
        summary: 'Create a new election',
        description: 'Creates a new election in the system (requires manage-election permission)',
        security: [['sanctum' => []]],
        tags: ['Elections'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'type', 'election_date', 'status'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: '2026 Parliamentary Elections'),
                    new OA\Property(property: 'type', type: 'string', enum: ['Parliamentary', 'Presidential', 'Municipal'], example: 'Parliamentary'),
                    new OA\Property(property: 'election_date', type: 'string', format: 'date', example: '2026-05-15'),
                    new OA\Property(property: 'status', type: 'string', enum: ['Draft', 'Active', 'Completed', 'Cancelled'], example: 'Draft'),
                    new OA\Property(property: 'decree_no', type: 'string', maxLength: 100, example: 'DECREE-2026-001'),
                    new OA\Property(property: 'description', type: 'string', example: 'Lebanese parliamentary elections for 128 seats')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Election created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string'),
                                new OA\Property(property: 'type', type: 'string'),
                                new OA\Property(property: 'election_date', type: 'string', format: 'date'),
                                new OA\Property(property: 'status', type: 'string'),
                                new OA\Property(property: 'decree_no', type: 'string'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function store(StoreElectionRequest $request): JsonResponse
    {
        // authorize
        if (!Gate::allows('manage', Election::class)) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $data = $request->validated();
        $data['election_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();
        $election = Election::create($data);

        return response()->json(['success' => true, 'data' => new ElectionResource($election)], 201);
    }

    #[OA\Put(
        path: '/api/v1/elections/{id}',
        summary: 'Update an election',
        description: 'Updates an existing election (requires manage-election permission)',
        security: [['sanctum' => []]],
        tags: ['Elections'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Election UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, example: '2026 Parliamentary Elections - Updated'),
                    new OA\Property(property: 'type', type: 'string', enum: ['Parliamentary', 'Presidential', 'Municipal']),
                    new OA\Property(property: 'election_date', type: 'string', format: 'date', example: '2026-05-20'),
                    new OA\Property(property: 'status', type: 'string', enum: ['Draft', 'Active', 'Completed', 'Cancelled']),
                    new OA\Property(property: 'decree_no', type: 'string', maxLength: 100),
                    new OA\Property(property: 'description', type: 'string')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Election updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Election not found'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function update(UpdateElectionRequest $request, string $id): JsonResponse
    {
        $election = Election::findOrFail($id);

        if (!Gate::forUser($request->user())->allows('manage', $election)) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $election->update($request->validated());

        return response()->json(['success' => true, 'data' => new ElectionResource($election)]);
    }

    #[OA\Delete(
        path: '/api/v1/elections/{id}',
        summary: 'Delete an election',
        description: 'Deletes an election from the system (requires manage-election permission)',
        security: [['sanctum' => []]],
        tags: ['Elections'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Election UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Election deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true)
                    ]
                )
            ),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Election not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function destroy(string $id): JsonResponse
    {
        $election = Election::findOrFail($id);

        if (!Gate::forUser(request()->user())->allows('manage', $election)) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $election->delete();

        return response()->json(['success' => true]);
    }
}
