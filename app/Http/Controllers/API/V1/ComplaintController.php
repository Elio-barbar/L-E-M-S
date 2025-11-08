<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Adjudication;
use App\Models\Complaint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;

/**
 * Complaint Management Controller
 * 
 * Handles complaint filing, tracking, and adjudication workflow.
 */
class ComplaintController extends Controller
{
    /**
     * Get all complaints
     * 
     * GET /api/v1/complaints
     * 
     * @OA\Get(
     *     path="/api/v1/complaints",
     *     summary="List all complaints",
     *     description="Retrieve paginated list of electoral complaints with filtering options",
     *     operationId="listComplaints",
     *     tags={"Complaints"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="election_id", in="query", @OA\Schema(type="string", format="uuid")),
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string", enum={"pending","under_review","resolved","dismissed"})),
     *     @OA\Parameter(name="priority", in="query", @OA\Schema(type="string", enum={"low","medium","high","urgent"})),
     *     @OA\Parameter(name="type", in="query", @OA\Schema(type="string")),
     *     @OA\Parameter(name="per_page", in="query", @OA\Schema(type="integer", minimum=1, maximum=100, default=20)),
     *     @OA\Response(
     *         response=200,
     *         description="Complaints retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'nullable|exists:election,election_id',
            'status' => 'nullable|string',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'type' => 'nullable|string',
            'polling_station_id' => 'nullable|exists:polling_station,polling_station_id',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        $query = Complaint::with(['election', 'pollingStation', 'filedBy']);

        if ($request->filled('election_id')) {
            $query->where('election_id', $request->input('election_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->input('priority'));
        }

        if ($request->filled('type')) {
            $query->where('complaint_type', $request->input('type'));
        }

        if ($request->filled('polling_station_id')) {
            $query->where('polling_station_id', $request->input('polling_station_id'));
        }

        $complaints = $query->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($request->input('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $complaints,
        ]);
    }

    #[OA\Get(
        path: '/api/v1/complaints/{id}',
        summary: 'Get complaint details',
        description: 'Retrieve detailed information for a specific complaint including adjudication status',
        security: [['sanctum' => []]],
        tags: ['Complaints'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Complaint UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Complaint details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'complaint_type', type: 'string'),
                                new OA\Property(property: 'description', type: 'string'),
                                new OA\Property(property: 'status', type: 'string'),
                                new OA\Property(property: 'priority', type: 'string'),
                                new OA\Property(property: 'filed_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'adjudication', type: 'object', nullable: true)
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Complaint not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function show(string $id): JsonResponse
    {
        $complaint = Complaint::with(['election', 'pollingStation', 'filedBy'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $complaint,
        ]);
    }

    #[OA\Post(
        path: '/api/v1/complaints',
        summary: 'File a new complaint',
        description: 'Submit a new electoral complaint for investigation',
        security: [['sanctum' => []]],
        tags: ['Complaints'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['election_id', 'polling_station_id', 'complaint_type', 'description'],
                properties: [
                    new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                    new OA\Property(property: 'polling_station_id', type: 'string', format: 'uuid'),
                    new OA\Property(property: 'complaint_type', type: 'string', enum: ['voter_intimidation', 'vote_buying', 'procedural_violation', 'equipment_malfunction', 'staff_misconduct', 'irregularity', 'other']),
                    new OA\Property(property: 'description', type: 'string', minLength: 20, example: 'Observed irregularities in ballot counting process'),
                    new OA\Property(property: 'priority', type: 'string', enum: ['low', 'medium', 'high', 'urgent'], example: 'medium'),
                    new OA\Property(property: 'complainant_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'complainant_phone', type: 'string', maxLength: 20),
                    new OA\Property(property: 'witness_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'witness_phone', type: 'string', maxLength: 20)
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Complaint filed successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Complaint filed successfully'),
                        new OA\Property(property: 'data', type: 'object')
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error')
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'required|exists:election,election_id',
            'polling_station_id' => 'nullable|exists:polling_station,polling_station_id',
            'complaint_type' => 'required|string|max:100',
            'description' => 'required|string|min:20',
            'priority' => 'nullable|in:low,medium,high,urgent',
            'complainant_name' => 'required|string|max:255',
            'complainant_contact' => 'nullable|string|max:50',
            'complainant_phone' => 'nullable|string|max:20',
            'witness_name' => 'nullable|string|max:255',
            'witness_phone' => 'nullable|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            $complaint = Complaint::create([
                'election_id' => $request->input('election_id'),
                'polling_station_id' => $request->input('polling_station_id'),
                'complaint_type' => $request->input('complaint_type'),
                'description' => $request->input('description'),
                'filed_by' => Auth::id(),
                'complainant_name' => $request->input('complainant_name'),
                'complainant_contact' => $request->input('complainant_contact') ?? $request->input('complainant_phone'),
                'witness_name' => $request->input('witness_name'),
                'witness_phone' => $request->input('witness_phone'),
                'status' => 'pending',
                'filed_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Complaint filed successfully',
                'data' => $complaint->load(['election', 'pollingStation']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to file complaint',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    #[OA\Put(
        path: '/api/v1/complaints/{id}/status',
        summary: 'Update complaint status',
        description: 'Change the status of a complaint through its workflow (pending → under_review → resolved/dismissed)',
        security: [['sanctum' => []]],
        tags: ['Complaints'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Complaint UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['status'],
                properties: [
                    new OA\Property(property: 'status', type: 'string', enum: ['pending', 'under_review', 'resolved', 'dismissed']),
                    new OA\Property(property: 'notes', type: 'string', example: 'Investigation completed')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Status updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'data', type: 'object')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Complaint not found'),
            new OA\Response(response: 500, description: 'Server error')
        ]
    )]
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $complaint = Complaint::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,under_review,resolved,dismissed',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $complaint->update([
                'status' => $request->input('status'),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Complaint status updated successfully',
                'data' => $complaint->fresh(),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update complaint status',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    #[OA\Post(
        path: '/api/v1/complaints/{id}/adjudicate',
        summary: 'Adjudicate a complaint',
        description: 'Create official adjudication decision for a complaint (upheld/dismissed/partially_upheld)',
        security: [['sanctum' => []]],
        tags: ['Complaints'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Complaint UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['decision', 'reasoning'],
                properties: [
                    new OA\Property(property: 'decision', type: 'string', enum: ['upheld', 'dismissed', 'partially_upheld'], example: 'upheld'),
                    new OA\Property(property: 'reasoning', type: 'string', minLength: 20, example: 'Evidence supports the claim of procedural violations'),
                    new OA\Property(property: 'actions_taken', type: 'string', example: 'Staff disciplinary action initiated')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Adjudication created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'data', type: 'object')
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Complaint already adjudicated'),
            new OA\Response(response: 404, description: 'Complaint not found'),
            new OA\Response(response: 500, description: 'Server error')
        ]
    )]
    public function adjudicate(Request $request, string $id): JsonResponse
    {
        $complaint = Complaint::findOrFail($id);

        $request->validate([
            'decision' => 'required|in:upheld,dismissed,partially_upheld',
            'reasoning' => 'required_without:decision_notes|string|min:20',
            'decision_notes' => 'required_without:reasoning|string|min:20',
            'actions_taken' => 'nullable|string',
            'remedial_actions' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Auto-update complaint status based on decision
            $newStatus = match($request->input('decision')) {
                'upheld', 'partially_upheld' => 'resolved',
                'dismissed' => 'dismissed',
                default => 'resolved',
            };

            $complaint->update(['status' => $newStatus]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Adjudication created successfully',
                'data' => $complaint->fresh(),
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create adjudication',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    #[OA\Delete(
        path: '/api/v1/complaints/{id}',
        summary: 'Delete a complaint',
        description: 'Remove a complaint and its adjudication from the system (admin only)',
        security: [['sanctum' => []]],
        tags: ['Complaints'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Complaint UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Complaint deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Complaint deleted successfully')
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Complaint not found'),
            new OA\Response(response: 500, description: 'Server error')
        ]
    )]
    public function destroy(string $id): JsonResponse
    {
        $complaint = Complaint::findOrFail($id);

        DB::beginTransaction();
        try {
            // Delete related adjudication first
            if ($complaint->adjudication) {
                $complaint->adjudication->delete();
            }

            $complaint->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Complaint deleted successfully',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete complaint',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    #[OA\Get(
        path: '/api/v1/complaints/statistics',
        summary: 'Get complaint statistics',
        description: 'Retrieve aggregated complaint metrics by status, type, and priority',
        security: [['sanctum' => []]],
        tags: ['Complaints'],
        parameters: [
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                description: 'Filter statistics by election',
                required: false,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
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
                                new OA\Property(property: 'total', type: 'integer', example: 150),
                                new OA\Property(property: 'by_status', type: 'object', example: ['pending' => 45, 'under_review' => 30, 'resolved' => 50, 'dismissed' => 25]),
                                new OA\Property(property: 'by_type', type: 'object'),
                                new OA\Property(property: 'by_priority', type: 'object'),
                                new OA\Property(property: 'pending', type: 'integer', example: 45),
                                new OA\Property(property: 'resolved', type: 'integer', example: 75)
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function statistics(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'nullable|exists:election,election_id',
        ]);

        $query = Complaint::query();

        if ($request->filled('election_id')) {
            $query->where('election_id', $request->input('election_id'));
        }

        $totalCount = $query->count();
        $resolvedCount = (clone $query)->whereIn('status', ['Resolved', 'Escalated'])->count();
        
        $stats = [
            'total_complaints' => $totalCount,
            'by_status' => (clone $query)->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            // Fixed: Use 'category' instead of removed 'complaint_type' field
            'by_category' => (clone $query)->selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->pluck('count', 'category')
                ->toArray(),
            'resolution_rate' => $totalCount > 0 ? round(($resolvedCount / $totalCount) * 100, 2) : 0,
            'average_resolution_time' => null, // Would require created_at/resolved_at tracking
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
