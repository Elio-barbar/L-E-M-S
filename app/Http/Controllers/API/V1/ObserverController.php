<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\ObserverAccreditation;
use App\Models\ObserverMission;
use App\Models\ObserverReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

/**
 * Observer Management Controller
 * 
 * Handles observer missions, accreditations, and reports.
 */
class ObserverController extends Controller
{
    /**
     * Get all observer missions
     * 
     * GET /api/v1/observers/missions
     * 
     * @OA\Get(
     *     path="/api/v1/observers/missions",
     *     summary="List observer missions",
     *     description="Retrieve paginated list of domestic and international observer missions",
     *     operationId="listObserverMissions",
     *     tags={"Observers"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="type", in="query", @OA\Schema(type="string", enum={"domestic","international"})),
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string", enum={"active","inactive","suspended"})),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer", default=20)),
     *     @OA\Response(
     *         response=200,
     *         description="Observer missions retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function getMissions(Request $request): JsonResponse
    {
        $request->validate([
            'type' => 'nullable|in:domestic,international',
            'status' => 'nullable|in:active,inactive,suspended',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = ObserverMission::withCount('accreditations');

        if ($request->filled('type')) {
            $query->where('mission_type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('accreditation_status', $request->input('status'));
        }

        $missions = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $missions,
        ]);
    }

    #[OA\Get(
        path: '/api/v1/observers/missions/{id}',
        summary: 'Get observer mission details',
        description: 'Retrieve detailed information for a specific observer mission with accreditations and reports',
        security: [['sanctum' => []]],
        tags: ['Observers'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Mission UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Mission details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'object')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Mission not found')
        ]
    )]
    public function getMission(string $id): JsonResponse
    {
        $mission = ObserverMission::with('accreditations.reports')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $mission,
        ]);
    }

    /**
     * Register a new observer mission
     * 
     * POST /api/v1/observers/missions
     */
    #[OA\Post(
        path: '/api/v1/observers/missions',
        summary: 'Register observer mission',
        description: 'Register a new domestic or international observer mission with auto-generated accreditation number',
        security: [['sanctum' => []]],
        tags: ['Observers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['organization_name', 'mission_type', 'contact_person', 'contact_email', 'contact_phone'],
                properties: [
                    new OA\Property(property: 'organization_name', type: 'string', maxLength: 255, example: 'International Election Observers Alliance'),
                    new OA\Property(property: 'mission_type', type: 'string', enum: ['domestic', 'international'], example: 'international'),
                    new OA\Property(property: 'contact_person', type: 'string', maxLength: 255, example: 'Dr. John Smith'),
                    new OA\Property(property: 'contact_email', type: 'string', format: 'email', maxLength: 255, example: 'contact@ieoa.org'),
                    new OA\Property(property: 'contact_phone', type: 'string', maxLength: 20, example: '+96171234567'),
                    new OA\Property(property: 'headquarters_address', type: 'string', nullable: true, example: 'Beirut Central District, Lebanon'),
                    new OA\Property(property: 'accreditation_number', type: 'string', nullable: true, description: 'Auto-generated if not provided'),
                    new OA\Property(property: 'accreditation_date', type: 'string', format: 'date', nullable: true, example: '2024-03-01'),
                    new OA\Property(property: 'accreditation_status', type: 'string', enum: ['active', 'inactive', 'suspended'], example: 'active'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Mission registered successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Observer mission registered successfully'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    public function createMission(Request $request): JsonResponse
    {
        $request->validate([
            'organization_name' => 'required|string|max:255',
            'mission_type' => 'required|in:domestic,international,Domestic,International',
            'contact_person' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'accreditation_number' => 'nullable|string',
            'accreditation_status' => 'nullable|in:pending_approval,approved,rejected,suspended',
        ]);

        DB::beginTransaction();
        try {
            $mission = ObserverMission::create([
                'org_name' => $request->input('organization_name'),
                'type' => ucfirst(strtolower($request->input('mission_type'))), // Capitalize: domestic -> Domestic
                'contact_person' => $request->input('contact_person'),
                'contact_email' => $request->input('contact_email'),
                'contact_phone' => $request->input('contact_phone'),
                'accreditation_status' => $request->input('accreditation_status', 'pending_approval'),
                'accred_decree_no' => $request->input('accreditation_number'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Observer mission registered successfully',
                'data' => $mission,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to register observer mission',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update observer mission
     * 
     * PUT /api/v1/observers/missions/{id}
     */
    #[OA\Put(
        path: '/api/v1/observers/missions/{id}',
        summary: 'Update observer mission',
        description: 'Update observer mission contact details and accreditation status',
        security: [['sanctum' => []]],
        tags: ['Observers'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Mission UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'organization_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'contact_person', type: 'string', maxLength: 255),
                    new OA\Property(property: 'contact_email', type: 'string', format: 'email', maxLength: 255),
                    new OA\Property(property: 'contact_phone', type: 'string', maxLength: 20),
                    new OA\Property(property: 'headquarters_address', type: 'string', nullable: true),
                    new OA\Property(property: 'accreditation_status', type: 'string', enum: ['active', 'inactive', 'suspended']),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Mission updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Observer mission updated successfully'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Mission not found'),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    public function updateMission(Request $request, string $id): JsonResponse
    {
        $mission = ObserverMission::findOrFail($id);

        $request->validate([
            'organization_name' => 'sometimes|required|string|max:255',
            'contact_person' => 'sometimes|required|string|max:255',
            'contact_email' => 'sometimes|required|email|max:255',
            'contact_phone' => 'sometimes|required|string|max:20',
            'headquarters_address' => 'nullable|string',
            'accreditation_status' => 'sometimes|in:active,inactive,suspended',
        ]);

        DB::beginTransaction();
        try {
            $mission->update($request->only([
                'organization_name',
                'contact_person',
                'contact_email',
                'contact_phone',
                'headquarters_address',
                'accreditation_status',
            ]));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Observer mission updated successfully',
                'data' => $mission,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update observer mission',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all observer accreditations
     * 
     * GET /api/v1/observers/accreditations
     */
    #[OA\Get(
        path: '/api/v1/observers/accreditations',
        summary: 'List observer accreditations',
        description: 'Retrieve paginated list of observer accreditations with optional filters for mission and status',
        security: [['sanctum' => []]],
        tags: ['Observers'],
        parameters: [
            new OA\Parameter(
                name: 'mission_id',
                in: 'query',
                required: false,
                description: 'Filter by mission ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'status',
                in: 'query',
                required: false,
                description: 'Filter by accreditation status',
                schema: new OA\Schema(type: 'string', enum: ['active', 'expired', 'revoked'])
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                required: false,
                description: 'Number of accreditations per page',
                schema: new OA\Schema(type: 'integer', default: 20, example: 20)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Accreditations retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                                new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'total', type: 'integer', example: 50),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function getAccreditations(Request $request): JsonResponse
    {
        $request->validate([
            'mission_id' => 'nullable|exists:observer_mission,id',
            'status' => 'nullable|in:active,expired,revoked',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = ObserverAccreditation::with(['mission', 'reports']);

        if ($request->filled('mission_id')) {
            $query->where('mission_id', $request->input('mission_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $accreditations = $query->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $accreditations,
        ]);
    }

    /**
     * Create observer accreditation
     * 
     * POST /api/v1/observers/accreditations
     */
    #[OA\Post(
        path: '/api/v1/observers/accreditations',
        summary: 'Create observer accreditation',
        description: 'Issue accreditation badge to individual observer with auto-generated badge number',
        security: [['sanctum' => []]],
        tags: ['Observers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['mission_id', 'observer_name', 'observer_nationality', 'observer_id_number', 'observer_phone', 'observer_email', 'valid_from', 'valid_until'],
                properties: [
                    new OA\Property(property: 'mission_id', type: 'string', format: 'uuid', description: 'Observer mission ID'),
                    new OA\Property(property: 'observer_name', type: 'string', maxLength: 255, example: 'Jane Doe'),
                    new OA\Property(property: 'observer_nationality', type: 'string', maxLength: 100, example: 'Canadian'),
                    new OA\Property(property: 'observer_id_number', type: 'string', maxLength: 100, example: 'P12345678'),
                    new OA\Property(property: 'observer_phone', type: 'string', maxLength: 20, example: '+1234567890'),
                    new OA\Property(property: 'observer_email', type: 'string', format: 'email', maxLength: 255, example: 'jane.doe@ieoa.org'),
                    new OA\Property(property: 'badge_number', type: 'string', nullable: true, description: 'Auto-generated if not provided'),
                    new OA\Property(property: 'valid_from', type: 'string', format: 'date', example: '2024-03-01'),
                    new OA\Property(property: 'valid_until', type: 'string', format: 'date', example: '2024-06-30'),
                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'expired', 'revoked'], example: 'active'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Accreditation created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Observer accreditation created successfully'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error - badge number must be unique'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    public function createAccreditation(Request $request): JsonResponse
    {
        $request->validate([
            'mission_id' => 'required|exists:observer_mission,mission_id',
            'observer_name' => 'required|string|max:255',
            'observer_nationality' => 'nullable|string|max:100',
            'observer_id_number' => 'required|string|max:100',
            'observer_phone' => 'nullable|string|max:20',
            'observer_email' => 'nullable|email|max:255',
            'badge_number' => 'nullable|string|unique:observer_accreditation,badge_no',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after:valid_from',
            'status' => 'nullable|in:pending,approved,rejected,suspended',
            'election_id' => 'nullable|exists:election,election_id',
        ]);

        DB::beginTransaction();
        try {
            $accreditation = ObserverAccreditation::create([
                'mission_id' => $request->input('mission_id'),
                'election_id' => $request->input('election_id'),
                'observer_name' => $request->input('observer_name'),  // Uses accessor to set holder_name
                'observer_id_number' => $request->input('observer_id_number'),
                'badge_number' => $request->input('badge_number') ?? 'OBS-' . now()->format('Ymd') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT),  // Uses accessor to set badge_no
                'valid_from' => $request->input('valid_from'),
                'valid_to' => $request->input('valid_until'),  // Map valid_until to valid_to
                'status' => $request->input('status', 'pending'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Observer accreditation created successfully',
                'data' => $accreditation->load('mission'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create observer accreditation',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all observer reports
     * 
     * GET /api/v1/observers/reports
     */
    #[OA\Get(
        path: '/api/v1/observers/reports',
        summary: 'List observer reports',
        description: 'Retrieve paginated list of observer reports with filters for accreditation, polling station, report type, and assessment',
        security: [['sanctum' => []]],
        tags: ['Observers'],
        parameters: [
            new OA\Parameter(
                name: 'accreditation_id',
                in: 'query',
                required: false,
                description: 'Filter by accreditation ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'polling_station_id',
                in: 'query',
                required: false,
                description: 'Filter by polling station ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
            new OA\Parameter(
                name: 'report_type',
                in: 'query',
                required: false,
                description: 'Filter by report type',
                schema: new OA\Schema(type: 'string', enum: ['opening', 'voting', 'closing', 'counting', 'incident', 'general'])
            ),
            new OA\Parameter(
                name: 'assessment',
                in: 'query',
                required: false,
                description: 'Filter by overall assessment',
                schema: new OA\Schema(type: 'string', enum: ['satisfactory', 'minor_issues', 'major_concerns', 'critical'])
            ),
            new OA\Parameter(
                name: 'per_page',
                in: 'query',
                required: false,
                description: 'Number of reports per page',
                schema: new OA\Schema(type: 'integer', default: 20, example: 20)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Reports retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'current_page', type: 'integer', example: 1),
                                new OA\Property(property: 'data', type: 'array', items: new OA\Items(type: 'object')),
                                new OA\Property(property: 'total', type: 'integer', example: 200),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function getReports(Request $request): JsonResponse
    {
        $request->validate([
            'accreditation_id' => 'nullable|exists:observer_accreditation,id',
            'polling_station_id' => 'nullable|exists:polling_station,id',
            'report_type' => 'nullable|in:opening,voting,closing,counting,incident,general',
            'assessment' => 'nullable|in:satisfactory,minor_issues,major_concerns,critical',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = ObserverReport::with(['accreditation.mission', 'pollingStation']);

        if ($request->filled('accreditation_id')) {
            $query->where('accreditation_id', $request->input('accreditation_id'));
        }

        if ($request->filled('polling_station_id')) {
            $query->where('polling_station_id', $request->input('polling_station_id'));
        }

        if ($request->filled('report_type')) {
            $query->where('report_type', $request->input('report_type'));
        }

        if ($request->filled('assessment')) {
            $query->where('overall_assessment', $request->input('assessment'));
        }

        $reports = $query->orderBy('report_time', 'desc')
            ->paginate($request->input('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $reports,
        ]);
    }

    /**
     * Submit observer report
     * 
     * POST /api/v1/observers/reports
     */
    #[OA\Post(
        path: '/api/v1/observers/reports',
        summary: 'Submit observer report',
        description: 'Submit observation report for specific polling station with detailed observations and assessment',
        security: [['sanctum' => []]],
        tags: ['Observers'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['accreditation_id', 'polling_station_id', 'report_type', 'report_time', 'observations', 'overall_assessment'],
                properties: [
                    new OA\Property(property: 'accreditation_id', type: 'string', format: 'uuid', description: 'Observer accreditation ID'),
                    new OA\Property(property: 'polling_station_id', type: 'string', format: 'uuid', description: 'Polling station being observed'),
                    new OA\Property(property: 'report_type', type: 'string', enum: ['opening', 'voting', 'closing', 'counting', 'incident', 'general'], example: 'voting'),
                    new OA\Property(property: 'report_time', type: 'string', format: 'date-time', example: '2024-03-15T14:30:00Z'),
                    new OA\Property(property: 'observations', type: 'string', minLength: 50, example: 'Voting process proceeding smoothly. Staff members are following procedures correctly. Voters are being processed efficiently with minimal wait times.'),
                    new OA\Property(property: 'issues_noted', type: 'string', nullable: true, example: 'Minor delay in opening due to equipment setup'),
                    new OA\Property(property: 'overall_assessment', type: 'string', enum: ['satisfactory', 'minor_issues', 'major_concerns', 'critical'], example: 'satisfactory'),
                    new OA\Property(property: 'recommendations', type: 'string', nullable: true, example: 'Consider additional staff training on equipment setup'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Report submitted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Observer report submitted successfully'),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error - observations must be at least 50 characters'),
            new OA\Response(response: 500, description: 'Server error'),
        ]
    )]
    public function createReport(Request $request): JsonResponse
    {
        $request->validate([
            'accreditation_id' => 'required|exists:observer_accreditation,id',
            'polling_station_id' => 'required|exists:polling_station,id',
            'report_type' => 'required|in:opening,voting,closing,counting,incident,general',
            'report_time' => 'required|date',
            'observations' => 'required|string|min:50',
            'issues_noted' => 'nullable|string',
            'overall_assessment' => 'required|in:satisfactory,minor_issues,major_concerns,critical',
            'recommendations' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $report = ObserverReport::create([
                'accreditation_id' => $request->input('accreditation_id'),
                'polling_station_id' => $request->input('polling_station_id'),
                'report_type' => $request->input('report_type'),
                'report_time' => $request->input('report_time'),
                'observations' => $request->input('observations'),
                'issues_noted' => $request->input('issues_noted'),
                'overall_assessment' => $request->input('overall_assessment'),
                'recommendations' => $request->input('recommendations'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Observer report submitted successfully',
                'data' => $report->load(['accreditation', 'pollingStation']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit observer report',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get observer statistics
     * 
     * GET /api/v1/observers/statistics
     */
    #[OA\Get(
        path: '/api/v1/observers/statistics',
        summary: 'Get observer statistics',
        description: 'Retrieve comprehensive statistics on observer missions, accreditations, and reports',
        security: [['sanctum' => []]],
        tags: ['Observers'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Statistics retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'missions',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'total', type: 'integer', example: 15),
                                        new OA\Property(property: 'domestic', type: 'integer', example: 8),
                                        new OA\Property(property: 'international', type: 'integer', example: 7),
                                        new OA\Property(property: 'active', type: 'integer', example: 12),
                                    ]
                                ),
                                new OA\Property(
                                    property: 'accreditations',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'total', type: 'integer', example: 150),
                                        new OA\Property(property: 'active', type: 'integer', example: 120),
                                        new OA\Property(property: 'expired', type: 'integer', example: 30),
                                    ]
                                ),
                                new OA\Property(
                                    property: 'reports',
                                    type: 'object',
                                    properties: [
                                        new OA\Property(property: 'total', type: 'integer', example: 500),
                                        new OA\Property(
                                            property: 'by_type',
                                            type: 'object',
                                            example: ['opening' => 100, 'voting' => 200, 'closing' => 100, 'counting' => 80, 'incident' => 15, 'general' => 5]
                                        ),
                                        new OA\Property(
                                            property: 'by_assessment',
                                            type: 'object',
                                            example: ['satisfactory' => 400, 'minor_issues' => 75, 'major_concerns' => 20, 'critical' => 5]
                                        ),
                                    ]
                                ),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_missions' => ObserverMission::count(),
            'missions_by_type' => [
                'domestic' => ObserverMission::where('type', 'Domestic')->count(),
                'international' => ObserverMission::where('type', 'International')->count(),
            ],
            'total_accredited_observers' => ObserverAccreditation::count(),
            'accreditations_by_status' => [
                'pending' => ObserverAccreditation::where('status', 'pending')->count(),
                'approved' => ObserverAccreditation::where('status', 'approved')->count(),
                'rejected' => ObserverAccreditation::where('status', 'rejected')->count(),
                'suspended' => ObserverAccreditation::where('status', 'suspended')->count(),
            ],
            'total_reports' => ObserverReport::count(),
            'reports_by_type' => ObserverReport::selectRaw('scope, COUNT(*) as count')
                ->groupBy('scope')
                ->pluck('count', 'scope')
                ->toArray(),
            'assessment_summary' => [
                'total_submitted' => ObserverReport::whereNotNull('submitted_ts')->count(),
                'pending_review' => ObserverReport::whereNull('submitted_ts')->count(),
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
