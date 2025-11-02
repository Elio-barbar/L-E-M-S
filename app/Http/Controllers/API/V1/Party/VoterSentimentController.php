<?php

namespace App\Http\Controllers\API\V1\Party;

use App\Http\Controllers\Controller;
use App\Http\Requests\Party\LogVoterOpinionRequest;
use App\Http\Resources\VoterOpinionResource;
use App\Models\VoterOpinion;
use App\Models\Voter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Voter Sentiment',
    description: 'Field worker tools for logging voter opinions and sentiment (Makina Intikhabiya data collection)'
)]
class VoterSentimentController extends Controller
{
    #[OA\Get(
        path: '/api/v1/voter-sentiment',
        summary: 'List voter opinions for current party',
        description: 'Retrieve paginated list of voter opinions logged by field workers for the authenticated user\'s party',
        security: [['sanctum' => []]],
        tags: ['Voter Sentiment'],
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
                description: 'Voter opinions retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'opinion_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'voter_name', type: 'string', example: 'Ali Khalil'),
                                    new OA\Property(property: 'sentiment', type: 'string', enum: ['positive', 'neutral', 'negative'], example: 'positive'),
                                    new OA\Property(property: 'notes', type: 'string', example: 'Voter expressed strong support for economic reform'),
                                    new OA\Property(property: 'logged_by', type: 'string', example: 'Ahmad Hassan (Delegate)'),
                                    new OA\Property(property: 'logged_at', type: 'string', format: 'datetime', example: '2022-05-10 14:30:00')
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
        // list opinions for current party with pagination
        $opinions = VoterOpinion::with('voter')->paginate(25);

        return response()->json(['success' => true, 'data' => VoterOpinionResource::collection($opinions)]);
    }

    #[OA\Post(
        path: '/api/v1/voters/{voter}/sentiment',
        summary: 'Log voter opinion',
        description: 'Field worker logs sentiment and notes after voter interaction',
        security: [['sanctum' => []]],
        tags: ['Voter Sentiment'],
        parameters: [
            new OA\Parameter(
                name: 'voter',
                in: 'path',
                required: true,
                description: 'Voter UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['sentiment', 'notes'],
                properties: [
                    new OA\Property(property: 'sentiment', type: 'string', enum: ['positive', 'neutral', 'negative'], example: 'positive'),
                    new OA\Property(property: 'notes', type: 'string', example: 'Voter expressed strong support for economic reform. Interested in attending rally.')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Voter opinion logged successfully (opinion_id, party_id, user_id auto-populated)',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'opinion_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'party_id', type: 'string', format: 'uuid', description: 'Auto-populated from authenticated user'),
                                new OA\Property(property: 'user_id', type: 'string', format: 'uuid', description: 'Delegate who logged opinion'),
                                new OA\Property(property: 'sentiment', type: 'string', example: 'positive'),
                                new OA\Property(property: 'notes', type: 'string')
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden - insufficient permissions'),
            new OA\Response(response: 404, description: 'Voter not found'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(LogVoterOpinionRequest $request, Voter $voter): JsonResponse
    {
        $this->authorize('create', VoterOpinion::class);

        $data = $request->validated();
        $data['opinion_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();
        $data['voter_id'] = $voter->voter_id;
        
        /** @var \App\Models\User $user */
        $user = $request->user();
        
        // New schema uses polymorphic relationship
        $data['subject_type'] = 'Party';
        $data['subject_id'] = $user->party_id ?? null;

        $opinion = VoterOpinion::create($data);

        return response()->json(['success' => true, 'data' => new VoterOpinionResource($opinion)], 201);
    }
}
