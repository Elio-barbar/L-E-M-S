<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\ElectoralZone;
use App\Models\Result;
use App\Services\ResultsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use OpenApi\Attributes as OA;

class ResultsController extends Controller
{
    public function __construct(
        protected ResultsService $resultsService
    ) {}

    /**
     * Calculate results for a specific electoral zone
     * 
     * POST /api/v1/results/calculate
     * 
     * @OA\Post(
     *     path="/api/v1/results/calculate",
     *     summary="Calculate electoral results",
     *     description="Calculate results for a specific electoral zone using Lebanese proportional representation system with preferential voting",
     *     operationId="calculateResults",
     *     tags={"Results"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"election_id", "electoral_zone_id"},
     *             @OA\Property(property="election_id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440000"),
     *             @OA\Property(property="electoral_zone_id", type="string", format="uuid", example="660e8400-e29b-41d4-a716-446655440000")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Results calculated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Results calculated successfully"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=400, description="Calculation failed"),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized - requires calculate-results permission")
     * )
     */
    public function calculate(Request $request): JsonResponse
    {
        Gate::authorize('calculate-results');

        $request->validate([
            'election_id' => 'required|uuid|exists:election,election_id',
            'electoral_zone_id' => 'required|uuid|exists:electoral_zone,zone_id',
        ]);

        try {
            $results = $this->resultsService->calculateResults(
                $request->election_id,
                $request->electoral_zone_id
            );

            return response()->json([
                'message' => 'Results calculated successfully',
                'data' => $results,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to calculate results',
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Get results for an election
     * 
     * GET /api/v1/results/elections/{electionId}
     * 
     * @OA\Get(
     *     path="/api/v1/results/elections/{electionId}",
     *     summary="Get election results",
     *     description="Retrieve all published results for a specific election with summary statistics",
     *     operationId="getElectionResults",
     *     tags={"Results"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *         name="electionId",
     *         in="path",
     *         required=true,
     *         description="Election ID",
     *         @OA\Schema(type="string", format="uuid")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Election results retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="election", type="object"),
     *             @OA\Property(property="summary", type="object"),
     *             @OA\Property(property="results", type="array", @OA\Items(type="object"))
     *         )
     *     ),
     *     @OA\Response(response=404, description="Election not found"),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized - requires view-results permission")
     * )
     */
    public function getElectionResults(string $electionId): JsonResponse
    {
        // Public endpoint - no authorization required for viewing published results
        $election = Election::findOrFail($electionId);

        $results = Result::where('election_id', $electionId)
            ->where('status', '!=', 'Preliminary')
            ->with(['candidate', 'list', 'zone'])
            ->orderBy('zone_id')
            ->orderByDesc('is_winner')
            ->orderBy('rank_in_list')
            ->get();

        $summary = $this->resultsService->getElectionSummary($electionId);

        return response()->json([
            'election' => [
                'id' => $election->id,
                'name' => $election->name_en,
                'date' => $election->election_date,
            ],
            'summary' => $summary,
            'results' => $results,
        ]);
    }

    /**
     * Get results aggregated by party
     * 
     * GET /api/v1/results/elections/{electionId}/parties
     */
    public function getPartyResults(string $electionId): JsonResponse
    {
        $results = $this->resultsService->getResultsByParty($electionId);

        return response()->json([
            'data' => $results
        ]);
    }

    #[OA\Get(
        path: '/api/v1/results/zones/{zoneId}',
        summary: 'Get electoral zone results',
        description: 'Retrieve published results for a specific electoral zone, optionally filtered by election',
        security: [['sanctum' => []]],
        tags: ['Results'],
        parameters: [
            new OA\Parameter(
                name: 'zoneId',
                in: 'path',
                description: 'Electoral Zone UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                description: 'Filter by election ID',
                required: false,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Zone results retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'zone',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string', example: 'Beirut 1')
                            ]
                        ),
                        new OA\Property(
                            property: 'results',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'candidate_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'list_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'total_votes', type: 'integer'),
                                    new OA\Property(property: 'seats_won', type: 'integer'),
                                    new OA\Property(property: 'is_winner', type: 'boolean'),
                                    new OA\Property(property: 'rank', type: 'integer')
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Zone not found'),
            new OA\Response(response: 403, description: 'Unauthorized')
        ]
    )]
    public function getZoneResults(Request $request, string $zoneId): JsonResponse
    {
        // Public endpoint - no authorization required for viewing published results
        $request->validate([
            'election_id' => 'sometimes|uuid|exists:election,election_id',
        ]);

        $zone = ElectoralZone::findOrFail($zoneId);

        $query = Result::where('zone_id', $zoneId)
            ->where('status', '!=', 'Preliminary');

        if ($request->has('election_id')) {
            $query->where('election_id', $request->election_id);
        }

        $results = $query
            ->with(['candidate', 'list', 'election'])
            ->orderByDesc('is_winner')
            ->orderBy('rank')
            ->get();

        return response()->json([
            'zone' => [
                'id' => $zone->id,
                'name' => $zone->name_en,
            ],
            'results' => $results,
        ]);
    }

    #[OA\Get(
        path: '/api/v1/results/candidates/{candidateId}',
        summary: 'Get candidate results',
        description: 'Retrieve all published election results for a specific candidate across all elections and zones',
        security: [['sanctum' => []]],
        tags: ['Results'],
        parameters: [
            new OA\Parameter(
                name: 'candidateId',
                in: 'path',
                description: 'Candidate UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Candidate results retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'results',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'list_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'total_votes', type: 'integer'),
                                    new OA\Property(property: 'preferential_votes', type: 'integer'),
                                    new OA\Property(property: 'is_winner', type: 'boolean'),
                                    new OA\Property(property: 'rank', type: 'integer')
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 403, description: 'Unauthorized')
        ]
    )]
    public function getCandidateResults(string $candidateId): JsonResponse
    {
        // Public endpoint - no authorization required for viewing published results
        $results = Result::where('candidate_id', $candidateId)
            ->where('status', '!=', 'Preliminary')
            ->with(['election', 'zone', 'list'])
            ->get();

        return response()->json([
            'results' => $results,
        ]);
    }

    /**
     * Publish results
     * 
     * POST /api/v1/results/publish
     * 
     * @OA\Post(
     *     path="/api/v1/results/publish",
     *     summary="Publish electoral results",
     *     description="Make calculated results publicly visible for an election or specific electoral zone",
     *     operationId="publishResults",
     *     tags={"Results"},
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"election_id"},
     *             @OA\Property(property="election_id", type="string", format="uuid", example="550e8400-e29b-41d4-a716-446655440000"),
     *             @OA\Property(property="electoral_zone_id", type="string", format="uuid", example="660e8400-e29b-41d4-a716-446655440000", description="Optional - publish only for specific zone")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Results published successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="published_count", type="integer")
     *             )
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated"),
     *     @OA\Response(response=403, description="Unauthorized - requires publish-results permission")
     * )
     */
    public function publish(Request $request): JsonResponse
    {
        Gate::authorize('publish-results');

        $request->validate([
            'election_id' => 'required|uuid|exists:election,election_id',
            'electoral_zone_id' => 'sometimes|uuid|exists:electoral_zone,zone_id',
        ]);

        $published = $this->resultsService->publishResults(
            $request->election_id,
            $request->electoral_zone_id ?? null
        );

        return response()->json([
            'message' => "Published {$published} results",
            'data' => [
                'published_count' => $published,
            ],
        ]);
    }

    #[OA\Get(
        path: '/api/v1/results/reports/summary/{electionId}',
        summary: 'Get election summary report',
        description: 'Generate comprehensive summary report for an election with statistics by electoral zone',
        security: [['sanctum' => []]],
        tags: ['Results'],
        parameters: [
            new OA\Parameter(
                name: 'electionId',
                in: 'path',
                description: 'Election UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Summary report generated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'election',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string'),
                                new OA\Property(property: 'date', type: 'string', format: 'date')
                            ]
                        ),
                        new OA\Property(
                            property: 'summary',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'total_votes', type: 'integer'),
                                new OA\Property(property: 'total_seats', type: 'integer'),
                                new OA\Property(property: 'zones_count', type: 'integer')
                            ]
                        ),
                        new OA\Property(
                            property: 'zones',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'zone_name', type: 'string'),
                                    new OA\Property(property: 'total_votes', type: 'integer'),
                                    new OA\Property(property: 'seats_allocated', type: 'integer'),
                                    new OA\Property(property: 'lists', type: 'array', items: new OA\Items(type: 'object'))
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Election not found'),
            new OA\Response(response: 403, description: 'Unauthorized')
        ]
    )]
    public function getSummaryReport(string $electionId): JsonResponse
    {
        Gate::authorize('view-reports');

        $election = Election::findOrFail($electionId);
        $summary = $this->resultsService->getElectionSummary($electionId);

        // Get results by zone
        $zoneResults = Result::where('election_id', $electionId)
            ->where('status', '!=', 'Preliminary')
            ->whereNotNull('list_id')
            ->with(['zone', 'list'])
            ->get()
            ->groupBy('zone_id')
            ->map(function ($results, $zoneId) {
                $zone = $results->first()->zone;
                $zoneTotalVotes = $results->sum('total_list_votes_in_zone');
                
                return [
                    'zone_id' => $zoneId,
                    'zone_name' => $zone->name_en,
                    'total_votes' => $zoneTotalVotes,
                    'seats_allocated' => $results->sum('seats_won'),
                    'lists' => $results->map(function ($result) use ($zoneTotalVotes) {
                        return [
                            'list_name' => $result->list->name,
                            'votes' => $result->total_list_votes_in_zone,
                            'percentage' => $zoneTotalVotes > 0 ? round(($result->total_list_votes_in_zone / $zoneTotalVotes) * 100, 2) : 0,
                            'seats' => $result->seats_won,
                        ];
                    })->values(),
                ];
            })
            ->values();

        return response()->json([
            'election' => [
                'id' => $election->id,
                'name' => $election->name_en,
                'date' => $election->election_date,
            ],
            'summary' => $summary,
            'zones' => $zoneResults,
        ]);
    }

    #[OA\Get(
        path: '/api/v1/results/reports/detailed/{electionId}',
        summary: 'Get detailed election report',
        description: 'Generate detailed report with all candidates, lists, and preferential votes by electoral zone',
        security: [['sanctum' => []]],
        tags: ['Results'],
        parameters: [
            new OA\Parameter(
                name: 'electionId',
                in: 'path',
                description: 'Election UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Detailed report generated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'election',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'name', type: 'string'),
                                new OA\Property(property: 'date', type: 'string', format: 'date')
                            ]
                        ),
                        new OA\Property(
                            property: 'results',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'zone_name', type: 'string'),
                                    new OA\Property(
                                        property: 'lists',
                                        type: 'array',
                                        items: new OA\Items(
                                            properties: [
                                                new OA\Property(property: 'list_id', type: 'string', format: 'uuid'),
                                                new OA\Property(property: 'list_name', type: 'string'),
                                                new OA\Property(property: 'total_votes', type: 'integer'),
                                                new OA\Property(property: 'percentage', type: 'number', format: 'float'),
                                                new OA\Property(property: 'seats_won', type: 'integer'),
                                                new OA\Property(
                                                    property: 'candidates',
                                                    type: 'array',
                                                    items: new OA\Items(
                                                        properties: [
                                                            new OA\Property(property: 'candidate_id', type: 'string', format: 'uuid'),
                                                            new OA\Property(property: 'candidate_name', type: 'string'),
                                                            new OA\Property(property: 'preferential_votes', type: 'integer'),
                                                            new OA\Property(property: 'rank', type: 'integer'),
                                                            new OA\Property(property: 'is_winner', type: 'boolean')
                                                        ]
                                                    )
                                                )
                                            ]
                                        )
                                    )
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Election not found'),
            new OA\Response(response: 403, description: 'Unauthorized')
        ]
    )]
    public function getDetailedReport(string $electionId): JsonResponse
    {
        Gate::authorize('view-reports');

        $election = Election::findOrFail($electionId);

        $results = Result::where('election_id', $electionId)
            ->where('status', '!=', 'Preliminary')
            ->with(['candidate', 'list', 'zone'])
            ->get();

        // Group by zone, then by list
        $detailedResults = $results
            ->groupBy('zone_id')
            ->map(function ($zoneResults, $zoneId) {
                $zone = $zoneResults->first()->zone;
                $zoneTotalVotes = $zoneResults->sum('total_list_votes_in_zone');
                
                $listResults = $zoneResults
                    ->whereNotNull('list_id')
                    ->groupBy('list_id')
                    ->map(function ($listResults, $listId) use ($zoneResults, $zoneTotalVotes) {
                        $list = $listResults->first()->list;
                        $listTotal = $listResults->first();
                        
                        // Get candidates for this list
                        $candidates = $zoneResults
                            ->where('list_id', $listId)
                            ->whereNotNull('candidate_id')
                            ->map(function ($result) {
                                return [
                                    'candidate_id' => $result->candidate_id,
                                    'candidate_name' => $result->candidate->full_name_en ?? 'Unknown',
                                    'preferential_votes' => $result->total_preferential_votes,
                                    'rank' => $result->rank_in_list,
                                    'is_winner' => $result->is_winner,
                                ];
                            })
                            ->values();

                        return [
                            'list_id' => $listId,
                            'list_name' => $list->name,
                            'total_votes' => $listTotal->total_list_votes_in_zone,
                            'percentage' => $zoneTotalVotes > 0 ? round(($listTotal->total_list_votes_in_zone / $zoneTotalVotes) * 100, 2) : 0,
                            'seats_won' => $listTotal->seats_won,
                            'candidates' => $candidates,
                        ];
                    })
                    ->values();

                return [
                    'zone_id' => $zoneId,
                    'zone_name' => $zone->name_en,
                    'lists' => $listResults,
                ];
            })
            ->values();

        return response()->json([
            'election' => [
                'id' => $election->id,
                'name' => $election->name_en,
                'date' => $election->election_date,
            ],
            'results' => $detailedResults,
        ]);
    }
}
