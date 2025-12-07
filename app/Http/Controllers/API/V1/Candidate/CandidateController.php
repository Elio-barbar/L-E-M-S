<?php

namespace App\Http\Controllers\API\V1\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidateRequest;
use App\Http\Requests\Candidate\UpdateCandidateRequest;
use App\Http\Resources\CandidateResource;
use App\Models\Candidate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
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
                                    new OA\Property(property: 'status', type: 'string', enum: ['Approved', 'Rejected', 'Withdrawn'], example: 'Approved'),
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
        $items = Candidate::with(['parties', 'lists'])->get();
        return response()->json(['success' => true, 'data' => CandidateResource::collection($items)]);
    }

    #[OA\Get(
        path: '/api/v1/candidates/search',
        summary: 'Search candidates',
        description: 'Search candidates by name and filter by various criteria',
        security: [['sanctum' => []]],
        tags: ['Candidates'],
        parameters: [
            new OA\Parameter(name: 'q', in: 'query', description: 'Search query (name)', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'zone_id', in: 'query', description: 'Filter by Electoral Zone ID', required: false, schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'party_id', in: 'query', description: 'Filter by Party ID', required: false, schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'election_id', in: 'query', description: 'Filter by Election ID', required: false, schema: new OA\Schema(type: 'string', format: 'uuid')),
            new OA\Parameter(name: 'gender', in: 'query', description: 'Filter by Gender (M/F)', required: false, schema: new OA\Schema(type: 'string'))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Search results retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/CandidateResource'))
                    ]
                )
            )
        ]
    )]
    public function search(Request $request): JsonResponse
    {
        $query = Candidate::query()->with(['parties', 'lists.zone', 'lists.election']);

        // Text Search (Name)
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
            $concatEn = $driver === 'sqlite' ? "first_name_en || ' ' || last_name_en" : "CONCAT(first_name_en, ' ', last_name_en)";
            $concatAr = $driver === 'sqlite' ? "first_name_ar || ' ' || last_name_ar" : "CONCAT(first_name_ar, ' ', last_name_ar)";

            $query->where(function(Builder $q) use ($search, $concatEn, $concatAr) {
                $q->where('first_name_en', 'like', "%{$search}%")
                  ->orWhere('last_name_en', 'like', "%{$search}%")
                  ->orWhere('first_name_ar', 'like', "%{$search}%")
                  ->orWhere('last_name_ar', 'like', "%{$search}%")
                  ->orWhereRaw("{$concatEn} LIKE ?", ["%{$search}%"])
                  ->orWhereRaw("{$concatAr} LIKE ?", ["%{$search}%"]);
            });
        }

        // Filter by Gender
        if ($request->has('gender') && !empty($request->gender) && $request->gender !== 'All') {
            $query->where('gender', $request->gender);
        }

        // Filter by Party
        if ($request->has('party_id') && !empty($request->party_id) && $request->party_id !== 'All Parties') {
            $query->whereHas('parties', function (Builder $q) use ($request) {
                $q->where('party.party_id', $request->party_id);
            });
        }

        // Filter by Election
        if ($request->has('election_id') && !empty($request->election_id) && $request->election_id !== 'All Elections') {
            $query->whereHas('lists', function (Builder $q) use ($request) {
                $q->where('election_id', $request->election_id);
            });
        }

        // Filter by Zone
        if ($request->has('zone_id') && !empty($request->zone_id)) {
            $query->whereHas('lists', function (Builder $q) use ($request) {
                $q->where('zone_id', $request->zone_id);
            });
        }

        $candidates = $query->paginate(20);

        return response()->json([
            'success' => true,
            'data' => CandidateResource::collection($candidates),
            'meta' => [
                'current_page' => $candidates->currentPage(),
                'last_page' => $candidates->lastPage(),
                'total' => $candidates->total(),
            ]
        ]);
    }

    #[OA\Get(
        path: '/api/v1/candidates/zone/{zone_id}',
        summary: 'List candidates by zone',
        description: 'Returns a list of candidates running in a specific electoral zone',
        security: [['sanctum' => []]],
        tags: ['Candidates'],
        parameters: [
            new OA\Parameter(
                name: 'zone_id',
                in: 'path',
                description: 'Electoral Zone UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Candidates retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/CandidateResource'))
                    ]
                )
            )
        ]
    )]
    public function byZone(string $zone_id): JsonResponse
    {
        $candidates = Candidate::whereHas('lists', function (Builder $q) use ($zone_id) {
            $q->where('zone_id', $zone_id);
        })->with(['parties', 'lists'])->get();

        return response()->json([
            'success' => true,
            'data' => CandidateResource::collection($candidates)
        ]);
    }

    #[OA\Post(
        path: '/api/v1/candidates',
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
                required: ['national_id', 'first_name_en', 'last_name_en', 'status'],
                properties: [
                    new OA\Property(property: 'national_id', type: 'string', maxLength: 50, example: 'LB19850320123'),
                    new OA\Property(property: 'first_name_ar', type: 'string', maxLength: 50, example: 'جين'),
                    new OA\Property(property: 'middle_name_ar', type: 'string', maxLength: 50, example: 'ماري'),
                    new OA\Property(property: 'last_name_ar', type: 'string', maxLength: 50, example: 'سميث'),
                    new OA\Property(property: 'first_name_en', type: 'string', maxLength: 50, example: 'Jane'),
                    new OA\Property(property: 'middle_name_en', type: 'string', maxLength: 50, example: 'Marie'),
                    new OA\Property(property: 'last_name_en', type: 'string', maxLength: 50, example: 'Smith'),
                    new OA\Property(property: 'dob', type: 'string', format: 'date', example: '1985-03-20'),
                    new OA\Property(property: 'gender', type: 'string', enum: ['M', 'F', 'Other'], example: 'F'),
                    new OA\Property(property: 'religion_community', type: 'string', maxLength: 60, example: 'Sunni'),
                    new OA\Property(property: 'photo_url', type: 'string', format: 'url', maxLength: 250, example: 'https://example.com/photo.jpg'),
                    new OA\Property(property: 'education', type: 'string', maxLength: 200, example: 'Law Degree from Lebanese University'),
                    new OA\Property(property: 'contact_email', type: 'string', format: 'email', maxLength: 150, example: 'jane.smith@example.com'),
                    new OA\Property(property: 'phone', type: 'string', maxLength: 30, example: '+9611234567'),
                    new OA\Property(property: 'website', type: 'string', format: 'url', maxLength: 200, example: 'https://janesmith.com'),
                    new OA\Property(property: 'status', type: 'string', enum: ['Approved', 'Rejected', 'Withdrawn'], example: 'Approved')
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

        // Sync candidate_id to user table
        if (!empty($data['user_id'])) {
            $user = \App\Models\User::find($data['user_id']);
            if ($user) {
                $user->update(['candidate_id' => $candidate->candidate_id]);
            }
        }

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
                    new OA\Property(property: 'first_name_ar', type: 'string', maxLength: 50),
                    new OA\Property(property: 'middle_name_ar', type: 'string', maxLength: 50),
                    new OA\Property(property: 'last_name_ar', type: 'string', maxLength: 50),
                    new OA\Property(property: 'first_name_en', type: 'string', maxLength: 50),
                    new OA\Property(property: 'middle_name_en', type: 'string', maxLength: 50),
                    new OA\Property(property: 'last_name_en', type: 'string', maxLength: 50),
                    new OA\Property(property: 'gender', type: 'string', enum: ['M', 'F', 'Other']),
                    new OA\Property(property: 'religion_community', type: 'string', maxLength: 60),
                    new OA\Property(property: 'photo_url', type: 'string', format: 'url', maxLength: 250),
                    new OA\Property(property: 'education', type: 'string', maxLength: 200),
                    new OA\Property(property: 'contact_email', type: 'string', format: 'email', maxLength: 150),
                    new OA\Property(property: 'phone', type: 'string', maxLength: 30),
                    new OA\Property(property: 'website', type: 'string', format: 'url', maxLength: 200),
                    new OA\Property(property: 'status', type: 'string', enum: ['Approved', 'Rejected', 'Withdrawn'])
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

        // Get old user_id before update if it exists in the model (assuming Candidate model has user_id)
        // Note: The Candidate model might not have user_id column, but we are passing it in request to link User -> Candidate
        // If Candidate model DOES have user_id, we should track it.
        // Based on previous context, the link is on the User table (user.candidate_id).
        // So we need to find which user currently points to this candidate.
        $oldUser = \App\Models\User::where('candidate_id', $candidate->candidate_id)->first();
        $oldUserId = $oldUser ? $oldUser->user_id : null;

        $candidate->update($request->validated());

        $newUserId = $request->input('user_id');

        // If user_id is provided in the request, we update the link
        if ($request->has('user_id')) {
            if ($oldUserId !== $newUserId) {
                // Remove from old user
                if ($oldUser) {
                    $oldUser->update(['candidate_id' => null]);
                }
                // Add to new user
                if ($newUserId) {
                    $newUser = \App\Models\User::find($newUserId);
                    if ($newUser) {
                        $newUser->update(['candidate_id' => $candidate->candidate_id]);
                    }
                }
            }
        }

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

    #[OA\Get(
        path: '/api/v1/candidates/{id}/full',
        summary: 'Get complete candidate information with relationships',
        description: 'Returns detailed candidate information including all party affiliations and electoral lists',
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
                description: 'Complete candidate data retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'full_name_en', type: 'string', example: 'Jane Marie Smith'),
                                new OA\Property(property: 'full_name_ar', type: 'string', example: 'جين ماري سميث'),
                                new OA\Property(property: 'status', type: 'string', example: 'Approved'),
                                new OA\Property(property: 'contact_email', type: 'string', format: 'email'),
                                new OA\Property(property: 'phone', type: 'string'),
                                new OA\Property(property: 'religion_community', type: 'string'),
                                new OA\Property(
                                    property: 'parties',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                            new OA\Property(property: 'name', type: 'string', example: 'Future Movement'),
                                            new OA\Property(property: 'acronym', type: 'string', example: 'FM'),
                                            new OA\Property(property: 'logo_url', type: 'string', format: 'url'),
                                            new OA\Property(property: 'start_date', type: 'string', format: 'date', example: '2020-01-15'),
                                            new OA\Property(property: 'end_date', type: 'string', format: 'date', nullable: true, example: null),
                                            new OA\Property(property: 'is_current', type: 'boolean', example: true)
                                        ]
                                    )
                                ),
                                new OA\Property(
                                    property: 'lists',
                                    type: 'array',
                                    items: new OA\Items(
                                        properties: [
                                            new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                            new OA\Property(property: 'name', type: 'string', example: 'Change and Reform Bloc'),
                                            new OA\Property(property: 'list_no', type: 'integer', example: 12),
                                            new OA\Property(property: 'order_on_list', type: 'integer', example: 3),
                                            new OA\Property(property: 'eligibility_checked', type: 'boolean', example: true)
                                        ]
                                    )
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Candidate not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function showFull(string $id): JsonResponse
    {
        $candidate = Candidate::with(['parties', 'lists'])
            ->findOrFail($id);
        
        return response()->json([
            'success' => true, 
            'data' => new CandidateResource($candidate)
        ]);
    }
}
