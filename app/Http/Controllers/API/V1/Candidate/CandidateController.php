<?php

namespace App\Http\Controllers\API\V1\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidateRequest;
use App\Http\Requests\Candidate\UpdateCandidateRequest;
use App\Http\Resources\CandidateResource;
use App\Models\Candidate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Candidates',
    description: 'Candidate registration and management operations'
)]
class CandidateController extends Controller
{
    #[OA\Get(
        path: '/api/v1/candidates',
        summary: 'List all candidates',
        description: 'Returns a paginated list of electoral candidates',
        security: [['sanctum' => []]],
        tags: ['Candidates'],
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
                description: 'Candidates retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'full_name_en', type: 'string', example: 'Jane Smith'),
                                    new OA\Property(property: 'full_name_ar', type: 'string', example: 'جين سميث'),
                                    new OA\Property(property: 'status', type: 'string', enum: ['Pending', 'Approved', 'Rejected', 'Withdrawn'], example: 'Approved'),
                                    new OA\Property(property: 'contact_email', type: 'string', format: 'email'),
                                    new OA\Property(property: 'phone', type: 'string'),
                                    new OA\Property(property: 'religion_community', type: 'string', example: 'Sunni'),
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
    public function index(): JsonResponse
    {
        $items = Candidate::paginate(25);
        return response()->json(['success' => true, 'data' => CandidateResource::collection($items)]);
    }

    #[OA\Get(
        path: '/api/v1/candidates/{id}',
        summary: 'Get candidate details',
        description: 'Returns detailed information for a specific candidate',
        security: [['sanctum' => []]],
        tags: ['Candidates'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Candidate UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Candidate details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'full_name_en', type: 'string'),
                                new OA\Property(property: 'full_name_ar', type: 'string'),
                                new OA\Property(property: 'date_of_birth', type: 'string', format: 'date'),
                                new OA\Property(property: 'status', type: 'string'),
                                new OA\Property(property: 'contact_email', type: 'string', format: 'email'),
                                new OA\Property(property: 'phone', type: 'string'),
                                new OA\Property(property: 'religion_community', type: 'string'),
                                new OA\Property(property: 'biography', type: 'string'),
                                new OA\Property(property: 'education', type: 'string'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Candidate not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function show(string $id): JsonResponse
    {
        $candidate = Candidate::findOrFail($id);
        return response()->json(['success' => true, 'data' => new CandidateResource($candidate)]);
    }

    #[OA\Post(
        path: '/api/v1/candidates',
        summary: 'Register a new candidate',
        description: 'Creates a new candidate registration (requires create-candidate permission)',
        security: [['sanctum' => []]],
        tags: ['Candidates'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['full_name_en', 'full_name_ar', 'date_of_birth', 'religion_community', 'status'],
                properties: [
                    new OA\Property(property: 'full_name_en', type: 'string', maxLength: 255, example: 'Jane Smith'),
                    new OA\Property(property: 'full_name_ar', type: 'string', maxLength: 255, example: 'جين سميث'),
                    new OA\Property(property: 'date_of_birth', type: 'string', format: 'date', example: '1985-03-20'),
                    new OA\Property(property: 'contact_email', type: 'string', format: 'email', example: 'jane.smith@example.com'),
                    new OA\Property(property: 'phone', type: 'string', maxLength: 20, example: '+9611234567'),
                    new OA\Property(property: 'religion_community', type: 'string', example: 'Sunni'),
                    new OA\Property(property: 'status', type: 'string', enum: ['Pending', 'Approved', 'Rejected', 'Withdrawn'], example: 'Pending'),
                    new OA\Property(property: 'biography', type: 'string', example: 'Experienced politician with background in law'),
                    new OA\Property(property: 'education', type: 'string', example: 'Law Degree from Lebanese University')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Candidate registered successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'full_name_en', type: 'string'),
                                new OA\Property(property: 'status', type: 'string'),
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
    public function store(StoreCandidateRequest $request): JsonResponse
    {
        $this->authorize('create', Candidate::class);

        $data = $request->validated();
        $data['candidate_id'] = (string) Str::uuid();

        $candidate = Candidate::create($data);
        return response()->json(['success' => true, 'data' => new CandidateResource($candidate)], 201);
    }

    #[OA\Put(
        path: '/api/v1/candidates/{id}',
        summary: 'Update candidate information',
        description: 'Updates an existing candidate record (requires update-candidate permission)',
        security: [['sanctum' => []]],
        tags: ['Candidates'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Candidate UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'full_name_en', type: 'string', maxLength: 255),
                    new OA\Property(property: 'full_name_ar', type: 'string', maxLength: 255),
                    new OA\Property(property: 'contact_email', type: 'string', format: 'email'),
                    new OA\Property(property: 'phone', type: 'string', maxLength: 20),
                    new OA\Property(property: 'religion_community', type: 'string'),
                    new OA\Property(property: 'status', type: 'string', enum: ['Pending', 'Approved', 'Rejected', 'Withdrawn']),
                    new OA\Property(property: 'biography', type: 'string'),
                    new OA\Property(property: 'education', type: 'string')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Candidate updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Candidate not found'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function update(UpdateCandidateRequest $request, string $id): JsonResponse
    {
        $candidate = Candidate::findOrFail($id);
        $this->authorize('update', $candidate);

        $candidate->update($request->validated());
        return response()->json(['success' => true, 'data' => new CandidateResource($candidate)]);
    }

    #[OA\Delete(
        path: '/api/v1/candidates/{id}',
        summary: 'Delete a candidate',
        description: 'Removes a candidate from the system (requires delete-candidate permission)',
        security: [['sanctum' => []]],
        tags: ['Candidates'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Candidate UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Candidate deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true)
                    ]
                )
            ),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Candidate not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function destroy(string $id): JsonResponse
    {
        $candidate = Candidate::findOrFail($id);
        $this->authorize('delete', $candidate);
        $candidate->delete();
        return response()->json(['success' => true], 204);
    }
}
