<?php

namespace App\Http\Controllers\API\V1\Eligibility;

use App\Http\Controllers\Controller;
use App\Http\Requests\Eligibility\StoreVotingEligibilityRequest;
use App\Http\Requests\Eligibility\UpdateVotingEligibilityRequest;
use App\Http\Resources\VotingEligibilityResource;
use App\Models\VotingEligibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Voting Eligibility',
    description: 'Voter eligibility verification and status management'
)]
class VotingEligibilityController extends Controller
{
    #[OA\Get(
        path: '/api/v1/voting-eligibility',
        summary: 'List voting eligibility records',
        description: 'Retrieve paginated list of voter eligibility records with voter details',
        security: [['sanctum' => []]],
        tags: ['Voting Eligibility'],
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
                description: 'Eligibility records retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'elig_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'voter_name', type: 'string', example: 'Ali Khalil'),
                                    new OA\Property(property: 'is_eligible', type: 'boolean', example: true),
                                    new OA\Property(property: 'ineligibility_reason', type: 'string', nullable: true, example: 'Under 18 years old'),
                                    new OA\Property(property: 'verification_date', type: 'string', format: 'date', example: '2022-04-01')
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
        $items = VotingEligibility::with('voter')->paginate(25);
        return response()->json(['success' => true, 'data' => VotingEligibilityResource::collection($items)]);
    }

    #[OA\Get(
        path: '/api/v1/voting-eligibility/{id}',
        summary: 'Get voting eligibility details',
        description: 'Retrieve detailed eligibility information for a specific voter',
        security: [['sanctum' => []]],
        tags: ['Voting Eligibility'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Voting eligibility UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Eligibility details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'elig_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'is_eligible', type: 'boolean', example: false),
                                new OA\Property(property: 'ineligibility_reason', type: 'string', example: 'Criminal conviction'),
                                new OA\Property(property: 'verification_date', type: 'string', format: 'date', example: '2022-04-01')
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Eligibility record not found')
        ]
    )]
    public function show($id): JsonResponse
    {
        $item = VotingEligibility::findOrFail($id);
        return response()->json(['success' => true, 'data' => new VotingEligibilityResource($item)]);
    }

    #[OA\Post(
        path: '/api/v1/voting-eligibility',
        summary: 'Create voting eligibility record',
        description: 'Register new voter eligibility record after verification',
        security: [['sanctum' => []]],
        tags: ['Voting Eligibility'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['voter_id', 'is_eligible', 'verification_date'],
                properties: [
                    new OA\Property(property: 'voter_id', type: 'string', format: 'uuid', description: 'Voter UUID'),
                    new OA\Property(property: 'is_eligible', type: 'boolean', example: true),
                    new OA\Property(property: 'ineligibility_reason', type: 'string', nullable: true, example: 'Under 18 years old'),
                    new OA\Property(property: 'verification_date', type: 'string', format: 'date', example: '2022-04-01')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Eligibility record created successfully (elig_id auto-generated)',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'elig_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'is_eligible', type: 'boolean', example: true)
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(StoreVotingEligibilityRequest $request): JsonResponse
    {
        $this->authorize('create', VotingEligibility::class);

        $data = $request->validated();
        $data['elig_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $item = VotingEligibility::create($data);

        return response()->json(['success' => true, 'data' => new VotingEligibilityResource($item)], 201);
    }

    #[OA\Put(
        path: '/api/v1/voting-eligibility/{id}',
        summary: 'Update voting eligibility record',
        description: 'Update voter eligibility status or reason',
        security: [['sanctum' => []]],
        tags: ['Voting Eligibility'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Voting eligibility UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'is_eligible', type: 'boolean', example: false),
                    new OA\Property(property: 'ineligibility_reason', type: 'string', example: 'Criminal conviction'),
                    new OA\Property(property: 'verification_date', type: 'string', format: 'date', example: '2022-04-15')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Eligibility record updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'elig_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'is_eligible', type: 'boolean', example: false),
                                new OA\Property(property: 'ineligibility_reason', type: 'string', example: 'Criminal conviction')
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 404, description: 'Eligibility record not found'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function update(UpdateVotingEligibilityRequest $request, $id): JsonResponse
    {
        $item = VotingEligibility::findOrFail($id);
        $this->authorize('update', $item);

        $item->update($request->validated());
        return response()->json(['success' => true, 'data' => new VotingEligibilityResource($item)]);
    }

    #[OA\Delete(
        path: '/api/v1/voting-eligibility/{id}',
        summary: 'Delete voting eligibility record',
        description: 'Permanently remove voter eligibility record',
        security: [['sanctum' => []]],
        tags: ['Voting Eligibility'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Voting eligibility UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Eligibility record deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true)
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 404, description: 'Eligibility record not found')
        ]
    )]
    public function destroy($id): JsonResponse
    {
        $item = VotingEligibility::findOrFail($id);
        $this->authorize('delete', $item);
        $item->delete();
        return response()->json(['success' => true], 204);
    }
}
