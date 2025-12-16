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

    /**
     * Get Public Dashboard Statistics
     * 
     * GET /api/v1/results/dashboard
     */
    public function getPublicDashboardStats(Request $request): JsonResponse
    {
        // 1. Overview Stats
        // Use official registered voters count from zones
        $totalRegistered = \App\Models\ElectoralZone::sum('registered_voters');
        
        // If 0 (e.g. before seeding), fallback to voter count but warn
        if ($totalRegistered == 0) {
            $totalRegistered = \App\Models\Voter::count();
        }
        
        // Get total votes cast (sum of list votes in all zones)
        // We use list results (candidate_id is null) to avoid double counting
        $totalVotes = Result::whereNull('candidate_id')
            ->where('status', '!=', 'Preliminary')
            ->sum('total_list_votes_in_zone');

        $turnout = $totalRegistered > 0 ? round(($totalVotes / $totalRegistered) * 100, 1) : 0;
        
        $totalSeats = \App\Models\ElectoralZone::sum('seats_total');
        
        // Invalid ballots
        $invalidBallots = \App\Models\Vote::where('is_valid', false)->count(); 

        // 2. Seat Distribution by Party
        $partyResults = $this->resultsService->getResultsByParty($request->input('election_id', Election::first()?->election_id));
        $seatDistribution = $partyResults->map(function($p) use ($totalVotes, $totalSeats) {
            return [
                'party_name' => $p['party_name'],
                'seats_won' => $p['seats_won'],
                'total_votes' => $p['total_preferential_votes'], // Note: This is sum of pref votes, might differ slightly from list votes if not all voters cast pref
                'vote_share' => $totalVotes > 0 ? round(($p['total_preferential_votes'] / $totalVotes) * 100, 1) : 0,
                'seat_share' => $totalSeats > 0 ? round(($p['seats_won'] / $totalSeats) * 100, 1) : 0
            ];
        })->values();

        // 3. Top Candidates (Most Preferential Votes)
        $topCandidates = Result::whereNotNull('candidate_id')
            ->where('status', '!=', 'Preliminary')
            ->with(['candidate.parties', 'zone', 'list'])
            ->orderByDesc('total_preferential_votes')
            ->limit(5)
            ->get()
            ->map(function($r, $index) {
                return [
                    'name' => $r->candidate->full_name_en,
                    'party' => $r->candidate->parties->first()?->name ?? 'Independent',
                    'zone' => $r->zone->name_en,
                    'votes' => $r->total_preferential_votes,
                    'rank' => $index + 1, // Auto-increment rank based on sort order
                    'is_winner' => $r->is_winner
                ];
            });

        // 4. Highest Vote Getters (Lists) - Matching the "Highest Vote Getters" UI which likely means Lists or Candidates with high list votes?
        // The UI showed names, so it's likely candidates. 
        // If the UI distinguishes "Highest Vote Getters" (52k) vs "Most Preferential" (15k), 
        // the 52k is likely the List Votes of the list the candidate belongs to.
        $highestVoteGetters = Result::whereNotNull('candidate_id')
            ->where('status', '!=', 'Preliminary')
            ->with(['candidate', 'zone', 'list'])
            ->orderByDesc('total_list_votes_in_zone') // Order by their LIST's votes
            ->limit(5)
            ->get()
            ->map(function($r) {
                return [
                    'name' => $r->candidate->full_name_en,
                    'zone' => $r->zone->name_en,
                    'votes' => $r->total_list_votes_in_zone // List votes
                ];
            });

        // 5. Turnout Analysis by Zone
        $zones = ElectoralZone::with(['districts'])->get();
        $turnoutByZone = $zones->map(function($zone) {
            // Count registered voters in this zone (via new column)
            $registeredInZone = $zone->registered_voters;
            
            // Fallback if 0
            if (empty($registeredInZone)) {
                 $registeredInZone = \App\Models\Voter::whereHas('district.electoralZones', function($q) use ($zone) {
                    $q->where('electoral_zone.zone_id', $zone->zone_id);
                })->count();
            }

            // Get total votes in this zone
            $votesInZone = Result::where('zone_id', $zone->zone_id)
                ->whereNull('candidate_id')
                ->sum('total_list_votes_in_zone');

            $zoneTurnout = $registeredInZone > 0 ? round(($votesInZone / $registeredInZone) * 100, 1) : 0;

            return [
                'zone_id' => $zone->zone_id,
                'name' => $zone->name_en,
                'registered' => $registeredInZone,
                'votes' => $votesInZone,
                'turnout' => $zoneTurnout,
                'seats_total' => $zone->seats_total
            ];
        });

        $highestTurnout = $turnoutByZone->sortByDesc('turnout')->first();
        $lowestTurnout = $turnoutByZone->sortBy('turnout')->first();

        return response()->json([
            'overview' => [
                'total_votes_cast' => $totalVotes,
                'voter_turnout' => $turnout,
                'total_seats' => $totalSeats,
                'invalid_ballots' => $invalidBallots,
                'registered_voters' => $totalRegistered
            ],
            'seat_distribution' => $seatDistribution,
            'highest_vote_getters' => $highestVoteGetters, // List votes context
            'most_preferential_votes' => $topCandidates, // Preferential votes context
            'turnout_analysis' => [
                'national_turnout' => $turnout,
                'highest_turnout' => $highestTurnout,
                'lowest_turnout' => $lowestTurnout,
                'by_constituency' => $turnoutByZone->values()
            ]
        ]);
    }

    /**
     * Calculate results for an entire election
     * 
     * POST /api/v1/results/calculate/{electionId}
     */
    public function calculateElection(Request $request, string $electionId): JsonResponse
    {
        Gate::authorize('calculate-results');

        $election = Election::findOrFail($electionId);
        $zones = ElectoralZone::all();
        
        $results = [];
        $errors = [];
        
        foreach ($zones as $zone) {
            try {
                $results[$zone->zone_id] = $this->resultsService->calculateResults($electionId, $zone->zone_id);
            } catch (\Exception $e) {
                $errors[$zone->zone_id] = $e->getMessage();
            }
        }

        return response()->json([
            'message' => 'Election results calculation completed',
            'data' => $results,
            'errors' => $errors
        ]);
    }

    /**
     * Certify election results
     * 
     * POST /api/v1/results/elections/{electionId}/certify
     */
    public function certifyResults(Request $request, string $electionId): JsonResponse
    {
        // Gate::authorize('certify-results'); 
        
        $election = Election::findOrFail($electionId);
        $election->status = 'Certified';
        $election->save();

        return response()->json(['message' => 'Election results certified successfully']);
    }

    /**
     * Publish election results
     * 
     * POST /api/v1/results/elections/{electionId}/publish
     */
    public function publishResults(Request $request, string $electionId): JsonResponse
    {
        // Gate::authorize('publish-results');
        
        $election = Election::findOrFail($electionId);
        $election->status = 'Published';
        $election->save();

        return response()->json(['message' => 'Election results published successfully']);
    }
}
