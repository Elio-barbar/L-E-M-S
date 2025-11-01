<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Services\Party\DemographicsService;
use App\Services\Party\SentimentService;
use App\Services\Party\TurnoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

/**
 * Party Dashboard Controller
 * 
 * Provides analytics for party portal (Makina Intikhabiya feature)
 */
#[OA\Tag(
    name: 'Party Analytics',
    description: 'Real-time analytics for party campaign managers (Makina Intikhabiya) - sentiment tracking, demographics, turnout monitoring'
)]
class PartyDashboardController extends Controller
{
    public function __construct(
        protected SentimentService $sentimentService,
        protected DemographicsService $demographicsService,
        protected TurnoutService $turnoutService
    ) {}

    #[OA\Get(
        path: '/api/v1/party/dashboard',
        summary: 'Get party analytics dashboard overview',
        description: 'Retrieve comprehensive analytics including sentiment, demographics, and turnout statistics for Makina Intikhabiya feature',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dashboard data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(
                                    property: 'election',
                                    properties: [
                                        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                        new OA\Property(property: 'name', type: 'string', example: '2022 Lebanese Parliamentary Elections'),
                                        new OA\Property(property: 'date', type: 'string', format: 'date', example: '2022-05-15'),
                                        new OA\Property(property: 'status', type: 'string', enum: ['upcoming', 'ongoing', 'completed'], example: 'ongoing')
                                    ],
                                    type: 'object'
                                ),
                                new OA\Property(
                                    property: 'sentiment',
                                    properties: [
                                        new OA\Property(property: 'positive', type: 'integer', example: 1250),
                                        new OA\Property(property: 'neutral', type: 'integer', example: 450),
                                        new OA\Property(property: 'negative', type: 'integer', example: 300),
                                        new OA\Property(property: 'total_recorded', type: 'integer', example: 2000)
                                    ],
                                    type: 'object'
                                ),
                                new OA\Property(
                                    property: 'demographics',
                                    properties: [
                                        new OA\Property(property: 'age_groups', type: 'object', example: ['18-24' => 15, '25-34' => 25, '35-44' => 22]),
                                        new OA\Property(property: 'gender_distribution', type: 'object', example: ['male' => 52, 'female' => 48]),
                                        new OA\Property(property: 'religion_breakdown', type: 'object', example: ['Maronite' => 20, 'Sunni' => 25, 'Shia' => 18])
                                    ],
                                    type: 'object'
                                ),
                                new OA\Property(
                                    property: 'turnout',
                                    properties: [
                                        new OA\Property(property: 'total_eligible', type: 'integer', example: 50000),
                                        new OA\Property(property: 'total_voted', type: 'integer', example: 23000),
                                        new OA\Property(property: 'turnout_percentage', type: 'number', format: 'float', example: 46.0),
                                        new OA\Property(property: 'last_updated', type: 'string', format: 'datetime', example: '2022-05-15 14:30:00')
                                    ],
                                    type: 'object'
                                )
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Election not found'),
            new OA\Response(response: 422, description: 'Validation error - missing or invalid election_id')
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');
        $election = Election::findOrFail($electionId);

        return response()->json([
            'success' => true,
            'data' => [
                'election' => [
                    'id' => $election->id,
                    'name' => $election->name_en,
                    'date' => $election->election_date,
                    'status' => $election->status,
                ],
                'sentiment' => $this->sentimentService->getSentimentSummary($electionId),
                'demographics' => $this->demographicsService->getDemographicsSummary($electionId),
                'turnout' => $this->turnoutService->getTurnoutStatistics($electionId),
            ],
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/sentiment/summary',
        summary: 'Get sentiment analysis summary',
        description: 'Retrieve aggregated sentiment metrics showing positive/negative/neutral distribution of voter opinions',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sentiment summary retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'positive', type: 'integer', example: 1250),
                                new OA\Property(property: 'neutral', type: 'integer', example: 450),
                                new OA\Property(property: 'negative', type: 'integer', example: 300),
                                new OA\Property(property: 'total_recorded', type: 'integer', example: 2000),
                                new OA\Property(property: 'positive_percentage', type: 'number', format: 'float', example: 62.5),
                                new OA\Property(property: 'negative_percentage', type: 'number', format: 'float', example: 15.0)
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error - missing or invalid election_id')
        ]
    )]
    public function sentimentSummary(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->sentimentService->getSentimentSummary($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/sentiment/trends',
        summary: 'Get sentiment trends over time',
        description: 'Retrieve historical sentiment data showing how positive/negative opinions have evolved over a specified period (default: 30 days)',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'days',
                in: 'query',
                required: false,
                description: 'Number of days to retrieve trends for (default: 30, max: 90)',
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 90, example: 30)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sentiment trends retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(
                                    property: 'trends',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'date', type: 'string', format: 'date', example: '2022-05-10'),
                                            new OA\Property(property: 'positive', type: 'integer', example: 45),
                                            new OA\Property(property: 'neutral', type: 'integer', example: 20),
                                            new OA\Property(property: 'negative', type: 'integer', example: 15)
                                        ],
                                        type: 'object'
                                    )
                                )
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function sentimentTrends(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
            'days' => 'nullable|integer|min:1|max:90',
        ]);

        $electionId = $request->input('election_id');
        $days = $request->input('days', 30);

        return response()->json([
            'success' => true,
            'data' => $this->sentimentService->getSentimentTrends($electionId, $days),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/sentiment/zones',
        summary: 'Get sentiment breakdown by electoral zone',
        description: 'Retrieve sentiment distribution for each electoral zone (Beirut I, II, III, Mount Lebanon, North, South, Bekaa)',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Zone-based sentiment data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'zone_name', type: 'string', example: 'Beirut I'),
                                    new OA\Property(property: 'positive', type: 'integer', example: 450),
                                    new OA\Property(property: 'neutral', type: 'integer', example: 150),
                                    new OA\Property(property: 'negative', type: 'integer', example: 100),
                                    new OA\Property(property: 'total', type: 'integer', example: 700),
                                    new OA\Property(property: 'positive_percentage', type: 'number', format: 'float', example: 64.3)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function sentimentByZone(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->sentimentService->getSentimentByZone($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/sentiment/delegates',
        summary: 'Get sentiment by delegate (field worker performance)',
        description: 'Track individual delegate performance showing how many positive/negative opinions each field worker has recorded',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Delegate performance data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'delegate_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'delegate_name', type: 'string', example: 'Ahmad Hassan'),
                                    new OA\Property(property: 'zone', type: 'string', example: 'Beirut I'),
                                    new OA\Property(property: 'positive', type: 'integer', example: 120),
                                    new OA\Property(property: 'neutral', type: 'integer', example: 30),
                                    new OA\Property(property: 'negative', type: 'integer', example: 20),
                                    new OA\Property(property: 'total_contacts', type: 'integer', example: 170),
                                    new OA\Property(property: 'success_rate', type: 'number', format: 'float', example: 70.6)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function sentimentByDelegate(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->sentimentService->getSentimentByDelegate($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/follow-ups',
        summary: 'Get priority list of voters requiring follow-up',
        description: 'Retrieve list of voters with negative or neutral sentiment who should be contacted again by field workers',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'zone_id',
                in: 'query',
                required: false,
                description: 'Optional: Filter by electoral zone UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Follow-up list retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'voter_name', type: 'string', example: 'Fatima Al-Amin'),
                                    new OA\Property(property: 'zone', type: 'string', example: 'South Lebanon I'),
                                    new OA\Property(property: 'sentiment', type: 'string', enum: ['neutral', 'negative'], example: 'neutral'),
                                    new OA\Property(property: 'last_contact_date', type: 'string', format: 'date', example: '2022-05-10'),
                                    new OA\Property(property: 'contact_count', type: 'integer', example: 2),
                                    new OA\Property(property: 'priority', type: 'string', enum: ['high', 'medium', 'low'], example: 'high')
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function followUps(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
            'zone_id' => 'nullable|exists:electoral_zone,zone_id',
        ]);

        $electionId = $request->input('election_id');
        $zoneId = $request->input('zone_id');

        return response()->json([
            'success' => true,
            'data' => $this->sentimentService->getFollowUpList($electionId, $zoneId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/demographics',
        summary: 'Get demographics summary',
        description: 'Retrieve aggregated demographic data including age groups, gender distribution, and religious community breakdown',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Demographics summary retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(
                                    property: 'age_groups',
                                    type: 'object',
                                    example: ['18-24' => 15, '25-34' => 25, '35-44' => 22, '45-54' => 18, '55+' => 20]
                                ),
                                new OA\Property(
                                    property: 'gender_distribution',
                                    type: 'object',
                                    example: ['male' => 52, 'female' => 48]
                                ),
                                new OA\Property(
                                    property: 'religion_breakdown',
                                    type: 'object',
                                    example: ['Maronite' => 20, 'Sunni' => 25, 'Shia' => 18, 'Druze' => 10, 'Greek Orthodox' => 12, 'Other' => 15]
                                )
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function demographics(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->demographicsService->getDemographicsSummary($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/demographics/zones',
        summary: 'Get demographics breakdown by electoral zone',
        description: 'Retrieve demographic composition for each electoral zone, useful for targeted campaigning',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Zone-based demographics data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'zone_name', type: 'string', example: 'Beirut II'),
                                    new OA\Property(property: 'age_groups', type: 'object', example: ['18-24' => 18, '25-34' => 28, '35-44' => 22]),
                                    new OA\Property(property: 'gender_distribution', type: 'object', example: ['male' => 54, 'female' => 46]),
                                    new OA\Property(property: 'religion_breakdown', type: 'object', example: ['Sunni' => 45, 'Shia' => 20, 'Maronite' => 15])
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function demographicsByZone(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->demographicsService->getDemographicsByZone($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/demographics/age',
        summary: 'Get detailed age distribution analysis',
        description: 'Retrieve detailed age group breakdown with sentiment correlations for each age bracket',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Age distribution data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'age_group', type: 'string', example: '25-34'),
                                    new OA\Property(property: 'count', type: 'integer', example: 5000),
                                    new OA\Property(property: 'percentage', type: 'number', format: 'float', example: 25.0),
                                    new OA\Property(property: 'positive_sentiment', type: 'integer', example: 3200),
                                    new OA\Property(property: 'neutral_sentiment', type: 'integer', example: 1200),
                                    new OA\Property(property: 'negative_sentiment', type: 'integer', example: 600)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function ageDistribution(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->demographicsService->getAgeDistribution($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/demographics/gender',
        summary: 'Get gender analysis with sentiment correlations',
        description: 'Retrieve gender distribution and associated sentiment patterns',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Gender analysis data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'gender', type: 'string', enum: ['male', 'female'], example: 'female'),
                                    new OA\Property(property: 'count', type: 'integer', example: 9600),
                                    new OA\Property(property: 'percentage', type: 'number', format: 'float', example: 48.0),
                                    new OA\Property(property: 'positive_sentiment', type: 'integer', example: 6200),
                                    new OA\Property(property: 'neutral_sentiment', type: 'integer', example: 2100),
                                    new OA\Property(property: 'negative_sentiment', type: 'integer', example: 1300)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function genderAnalysis(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->demographicsService->getGenderAnalysis($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/demographics/religion',
        summary: 'Get religion/community analysis with sentiment',
        description: 'Retrieve religious community breakdown (Maronite, Sunni, Shia, Druze, Greek Orthodox, etc.) with sentiment patterns - critical for Lebanese confessional politics',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Religion analysis data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'religion', type: 'string', example: 'Sunni'),
                                    new OA\Property(property: 'count', type: 'integer', example: 5000),
                                    new OA\Property(property: 'percentage', type: 'number', format: 'float', example: 25.0),
                                    new OA\Property(property: 'positive_sentiment', type: 'integer', example: 3100),
                                    new OA\Property(property: 'neutral_sentiment', type: 'integer', example: 1200),
                                    new OA\Property(property: 'negative_sentiment', type: 'integer', example: 700)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function religionAnalysis(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->demographicsService->getReligionAnalysis($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/demographics/targets',
        summary: 'Get target demographics (underrepresented groups)',
        description: 'Identify demographic segments with low engagement or poor sentiment for targeted campaign efforts',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Target demographics identified successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'demographic_segment', type: 'string', example: 'Female 18-24'),
                                    new OA\Property(property: 'total_population', type: 'integer', example: 1500),
                                    new OA\Property(property: 'contacted', type: 'integer', example: 450),
                                    new OA\Property(property: 'engagement_rate', type: 'number', format: 'float', example: 30.0),
                                    new OA\Property(property: 'sentiment_score', type: 'number', format: 'float', example: 45.5),
                                    new OA\Property(property: 'priority', type: 'string', enum: ['high', 'medium', 'low'], example: 'high')
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function targetDemographics(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->demographicsService->getTargetDemographics($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/turnout',
        summary: 'Get overall turnout statistics',
        description: 'Retrieve real-time voter turnout data including total eligible voters, votes cast, and turnout percentage',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Turnout statistics retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'total_eligible', type: 'integer', example: 50000),
                                new OA\Property(property: 'total_voted', type: 'integer', example: 23000),
                                new OA\Property(property: 'turnout_percentage', type: 'number', format: 'float', example: 46.0),
                                new OA\Property(property: 'last_updated', type: 'string', format: 'datetime', example: '2022-05-15 14:30:00'),
                                new OA\Property(property: 'projected_final_turnout', type: 'number', format: 'float', example: 52.5)
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function turnout(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->turnoutService->getTurnoutStatistics($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/turnout/zones',
        summary: 'Get turnout breakdown by electoral zone',
        description: 'Compare turnout rates across different electoral zones to identify strongholds and weak areas',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Zone-based turnout data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'zone_name', type: 'string', example: 'Mount Lebanon I'),
                                    new OA\Property(property: 'eligible_voters', type: 'integer', example: 8000),
                                    new OA\Property(property: 'votes_cast', type: 'integer', example: 4200),
                                    new OA\Property(property: 'turnout_percentage', type: 'number', format: 'float', example: 52.5)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function turnoutByZone(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->turnoutService->getTurnoutByZone($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/turnout/hourly',
        summary: 'Get hourly turnout trends',
        description: 'Track hourly voting activity throughout election day (7am-7pm) to monitor peak times and adjust mobilization efforts',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Hourly turnout data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'hour', type: 'integer', example: 10),
                                    new OA\Property(property: 'votes_cast', type: 'integer', example: 3200),
                                    new OA\Property(property: 'cumulative_votes', type: 'integer', example: 12000),
                                    new OA\Property(property: 'cumulative_percentage', type: 'number', format: 'float', example: 24.0)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function hourlyTurnout(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->turnoutService->getHourlyTurnout($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/turnout/stations',
        summary: 'Get turnout by polling station',
        description: 'Detailed turnout data for individual polling stations, optionally filtered by electoral zone',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'zone_id',
                in: 'query',
                required: false,
                description: 'Optional: Filter by electoral zone UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Station-level turnout data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'station_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'station_code', type: 'string', example: 'BEI-01-001'),
                                    new OA\Property(property: 'station_name', type: 'string', example: 'Beirut Central School'),
                                    new OA\Property(property: 'zone', type: 'string', example: 'Beirut I'),
                                    new OA\Property(property: 'eligible_voters', type: 'integer', example: 850),
                                    new OA\Property(property: 'votes_cast', type: 'integer', example: 412),
                                    new OA\Property(property: 'turnout_percentage', type: 'number', format: 'float', example: 48.5)
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function turnoutByStation(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
            'zone_id' => 'nullable|exists:electoral_zone,id',
        ]);

        $electionId = $request->input('election_id');
        $zoneId = $request->input('zone_id');

        return response()->json([
            'success' => true,
            'data' => $this->turnoutService->getTurnoutByStation($electionId, $zoneId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/turnout/low-areas',
        summary: 'Identify low turnout areas requiring mobilization',
        description: 'Find polling stations or zones with below-threshold turnout rates for urgent mobilization efforts',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'threshold',
                in: 'query',
                required: false,
                description: 'Turnout percentage threshold (default: 40.0)',
                schema: new OA\Schema(type: 'number', format: 'float', minimum: 0, maximum: 100, example: 40.0)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Low turnout areas identified successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'area_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'area_name', type: 'string', example: 'South Beirut District'),
                                    new OA\Property(property: 'area_type', type: 'string', enum: ['zone', 'station'], example: 'station'),
                                    new OA\Property(property: 'eligible_voters', type: 'integer', example: 1200),
                                    new OA\Property(property: 'votes_cast', type: 'integer', example: 380),
                                    new OA\Property(property: 'turnout_percentage', type: 'number', format: 'float', example: 31.7),
                                    new OA\Property(property: 'urgency', type: 'string', enum: ['critical', 'high', 'medium'], example: 'critical')
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function lowTurnoutAreas(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
            'threshold' => 'nullable|numeric|min:0|max:100',
        ]);

        $electionId = $request->input('election_id');
        $threshold = $request->input('threshold', 40.0);

        return response()->json([
            'success' => true,
            'data' => $this->turnoutService->getLowTurnoutAreas($electionId, $threshold),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/turnout/mobilization',
        summary: 'Get mobilization targets (voters who haven\'t voted yet)',
        description: 'Generate list of registered supporters who have not yet voted, prioritized by sentiment and proximity to polling stations',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'zone_id',
                in: 'query',
                required: false,
                description: 'Optional: Filter by electoral zone UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Mobilization targets identified successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'voter_name', type: 'string', example: 'Hassan Nasrallah'),
                                    new OA\Property(property: 'phone', type: 'string', example: '+961-3-123456'),
                                    new OA\Property(property: 'zone', type: 'string', example: 'South Lebanon II'),
                                    new OA\Property(property: 'polling_station', type: 'string', example: 'Tyre Municipal Center'),
                                    new OA\Property(property: 'sentiment', type: 'string', enum: ['positive', 'neutral', 'negative'], example: 'positive'),
                                    new OA\Property(property: 'priority', type: 'string', enum: ['urgent', 'high', 'medium', 'low'], example: 'high')
                                ],
                                type: 'object'
                            )
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function mobilizationTargets(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
            'zone_id' => 'nullable|exists:electoral_zone,id',
        ]);

        $electionId = $request->input('election_id');
        $zoneId = $request->input('zone_id');

        return response()->json([
            'success' => true,
            'data' => $this->turnoutService->getMobilizationTargets($electionId, $zoneId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/turnout/comparison',
        summary: 'Compare turnout with previous elections',
        description: 'Historical comparison of current election turnout against previous elections (2018, 2009, 2005) to identify trends',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Current election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Turnout comparison data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(
                                    property: 'current_election',
                                    properties: [
                                        new OA\Property(property: 'year', type: 'integer', example: 2022),
                                        new OA\Property(property: 'turnout_percentage', type: 'number', format: 'float', example: 46.0),
                                        new OA\Property(property: 'total_votes', type: 'integer', example: 23000)
                                    ],
                                    type: 'object'
                                ),
                                new OA\Property(
                                    property: 'historical_elections',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'year', type: 'integer', example: 2018),
                                            new OA\Property(property: 'turnout_percentage', type: 'number', format: 'float', example: 49.2),
                                            new OA\Property(property: 'total_votes', type: 'integer', example: 24600)
                                        ],
                                        type: 'object'
                                    )
                                ),
                                new OA\Property(property: 'trend', type: 'string', enum: ['increasing', 'decreasing', 'stable'], example: 'decreasing'),
                                new OA\Property(property: 'percentage_change', type: 'number', format: 'float', example: -3.2)
                            ],
                            type: 'object'
                        )
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function turnoutComparison(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
        ]);

        $electionId = $request->input('election_id');

        return response()->json([
            'success' => true,
            'data' => $this->turnoutService->getTurnoutComparison($electionId),
        ]);
    }

    #[OA\Get(
        path: '/api/v1/party/export',
        summary: 'Export analytics data (planned feature)',
        description: 'Export comprehensive analytics data in JSON, CSV, or Excel format for offline analysis (future enhancement using maatwebsite/excel)',
        security: [['sanctum' => []]],
        tags: ['Party Analytics'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                required: true,
                description: 'Election UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'format',
                in: 'query',
                required: false,
                description: 'Export format (default: json)',
                schema: new OA\Schema(type: 'string', enum: ['json', 'csv', 'excel'], example: 'json')
            )
        ],
        responses: [
            new OA\Response(
                response: 501,
                description: 'Export functionality not yet implemented',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Export functionality coming soon')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function export(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
            'format' => 'nullable|in:json,csv,excel',
        ]);

        // TODO: Implement export functionality using maatwebsite/excel

        return response()->json([
            'success' => false,
            'message' => 'Export functionality coming soon',
        ], 501);
    }
}
