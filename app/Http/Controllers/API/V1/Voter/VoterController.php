<?php
//voterController
namespace App\Http\Controllers\API\V1\Voter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Voter\StoreVoterRequest;
use App\Http\Requests\Voter\UpdateVoterRequest;
use App\Http\Resources\VoterResource;
use App\Models\Voter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Voters',
    description: 'Voter registration and management operations'
)]
class VoterController extends Controller
{
    #[OA\Get(
        path: '/api/v1/voters',
        summary: 'List all voters',
        description: 'Returns a paginated list of registered voters',
        security: [['sanctum' => []]],
        tags: ['Voters'],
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
                description: 'Voters retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'national_id', type: 'string', example: '1234567890'),
                                    new OA\Property(property: 'full_name_en', type: 'string', example: 'John Doe'),
                                    new OA\Property(property: 'full_name_ar', type: 'string', example: 'جون دو'),
                                    new OA\Property(property: 'phone', type: 'string', example: '+9611234567'),
                                    new OA\Property(property: 'domicile_district_code', type: 'string', example: 'BEI'),
                                    new OA\Property(property: 'religion_community', type: 'string', example: 'Maronite'),
                                    new OA\Property(property: 'registration_status', type: 'string', example: 'Active'),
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
        $voters = Voter::paginate(25);
        return response()->json(['success' => true, 'data' => VoterResource::collection($voters)]);
    }

    #[OA\Get(
        path: '/api/v1/voters/{id}',
        summary: 'Get voter details',
        description: 'Returns detailed information for a specific voter',
        security: [['sanctum' => []]],
        tags: ['Voters'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Voter UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Voter details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'national_id', type: 'string', example: '1234567890'),
                                new OA\Property(property: 'full_name_en', type: 'string', example: 'John Doe'),
                                new OA\Property(property: 'full_name_ar', type: 'string', example: 'جون دو'),
                                new OA\Property(property: 'date_of_birth', type: 'string', format: 'date'),
                                new OA\Property(property: 'phone', type: 'string', example: '+9611234567'),
                                new OA\Property(property: 'email', type: 'string', format: 'email'),
                                new OA\Property(property: 'domicile_district_code', type: 'string'),
                                new OA\Property(property: 'religion_community', type: 'string'),
                                new OA\Property(property: 'registration_status', type: 'string'),
                                new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
                                new OA\Property(property: 'updated_at', type: 'string', format: 'date-time')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Voter not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function show($id): JsonResponse
    {
        $voter = Voter::findOrFail($id);
        return response()->json(['success' => true, 'data' => new VoterResource($voter)]);
    }

    #[OA\Post(
        path: '/api/v1/voters',
        summary: 'Register a new voter',
        description: 'Creates a new voter registration (requires create-voter permission)',
        security: [['sanctum' => []]],
        tags: ['Voters'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['national_id', 'full_name_en', 'full_name_ar', 'date_of_birth', 'domicile_district_code', 'religion_community'],
                properties: [
                    new OA\Property(property: 'national_id', type: 'string', maxLength: 20, example: '1234567890'),
                    new OA\Property(property: 'full_name_en', type: 'string', maxLength: 255, example: 'John Doe'),
                    new OA\Property(property: 'full_name_ar', type: 'string', maxLength: 255, example: 'جون دو'),
                    new OA\Property(property: 'date_of_birth', type: 'string', format: 'date', example: '1990-01-15'),
                    new OA\Property(property: 'phone', type: 'string', maxLength: 20, example: '+9611234567'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'john.doe@example.com'),
                    new OA\Property(property: 'domicile_district_code', type: 'string', example: 'BEI'),
                    new OA\Property(property: 'religion_community', type: 'string', example: 'Maronite'),
                    new OA\Property(property: 'registration_status', type: 'string', example: 'Active')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Voter registered successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'national_id', type: 'string'),
                                new OA\Property(property: 'full_name_en', type: 'string'),
                                new OA\Property(property: 'registration_status', type: 'string'),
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
    public function store(StoreVoterRequest $request): JsonResponse
    {
        $this->authorize('create', Voter::class);

        $data = $request->validated();
        $data['voter_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $voter = Voter::create($data);

        return response()->json(['success' => true, 'data' => new VoterResource($voter)], 201);
    }

    #[OA\Put(
        path: '/api/v1/voters/{id}',
        summary: 'Update voter information',
        description: 'Updates an existing voter record (requires update-voter permission)',
        security: [['sanctum' => []]],
        tags: ['Voters'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Voter UUID',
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
                    new OA\Property(property: 'phone', type: 'string', maxLength: 20),
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'domicile_district_code', type: 'string'),
                    new OA\Property(property: 'religion_community', type: 'string'),
                    new OA\Property(property: 'registration_status', type: 'string')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Voter updated successfully',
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
            new OA\Response(response: 404, description: 'Voter not found'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function update(UpdateVoterRequest $request, $id): JsonResponse
    {
        $voter = Voter::findOrFail($id);
        $this->authorize('update', $voter);

        $voter->update($request->validated());

        return response()->json(['success' => true, 'data' => new VoterResource($voter)]);
    }

    #[OA\Delete(
        path: '/api/v1/voters/{id}',
        summary: 'Delete a voter',
        description: 'Removes a voter from the system (requires delete-voter permission)',
        security: [['sanctum' => []]],
        tags: ['Voters'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Voter UUID',
                required: true,
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Voter deleted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true)
                    ]
                )
            ),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Voter not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function destroy($id): JsonResponse
    {
        $voter = Voter::findOrFail($id);
        $this->authorize('delete', $voter);
        $voter->delete();
        return response()->json(['success' => true], 204);
    }

    #[OA\Get(
        path: '/api/v1/voters/{id}/full',
        summary: 'Get complete voter profile',
        description: 'Returns comprehensive voter information including all registrations, eligibility records, opinions, and geographic data',
        security: [['sanctum' => []]],
        tags: ['Voters'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                description: 'Voter UUID or National ID',
                required: true,
                schema: new OA\Schema(type: 'string')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Complete voter profile retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'voter_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'national_id', type: 'string'),
                                new OA\Property(property: 'full_name_en', type: 'string'),
                                new OA\Property(property: 'full_name_ar', type: 'string'),
                                new OA\Property(property: 'dob', type: 'string', format: 'date'),
                                new OA\Property(property: 'gender', type: 'string'),
                                new OA\Property(property: 'religion_community', type: 'string'),
                                new OA\Property(property: 'phone', type: 'string'),
                                new OA\Property(
                                    property: 'domicile_district',
                                    type: 'object',
                                    description: 'Voter\'s domicile district with governorate'
                                ),
                                new OA\Property(
                                    property: 'registrations',
                                    type: 'array',
                                    description: 'All election registrations with voting status',
                                    items: new OA\Items(type: 'object')
                                ),
                                new OA\Property(
                                    property: 'voting_eligibilities',
                                    type: 'array',
                                    description: 'Eligibility records per election with zone assignments',
                                    items: new OA\Items(type: 'object')
                                ),
                                new OA\Property(
                                    property: 'voter_opinions',
                                    type: 'array',
                                    description: 'Sentiment and opinion surveys',
                                    items: new OA\Items(type: 'object')
                                ),
                                new OA\Property(
                                    property: 'submitted_lists',
                                    type: 'array',
                                    description: 'Electoral lists submitted by this voter as agent',
                                    items: new OA\Items(type: 'object')
                                )
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Voter not found'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    /**
     * Get complete voter information with all relationships
     */
    public function showFull(string $id): JsonResponse
    {
        // Load voter with all comprehensive relationships
        $voter = Voter::with([
            'domicileDistrict.governorate', // District with its governorate
            'registrations' => function($query) {
                $query->with([
                    'election:election_id,code,name_en,name_ar,election_date', // Election details
                    'station.center.district:district_id,code,name_en,name_ar' // Station → center → district
                ])->orderBy('registered_at_ts', 'desc');
            },
            'votingEligibilities' => function($query) {
                $query->with([
                    'election:election_id,code,name_en,name_ar',
                    'zone:zone_id,code,name_en,name_ar,seats_total',
                    'district:district_id,code,name_en,name_ar'
                ])->orderBy('created_at', 'desc');
            },
            'voterOpinions' => function($query) {
                $query->with([
                    'election:election_id,code,name_en',
                    'subject' // Polymorphic: party, candidate, or list
                ])->orderBy('survey_date', 'desc');
            },
            'submittedLists' => function($query) {
                $query->with([
                    'election:election_id,code,name_en',
                    'zone:zone_id,code,name_en,name_ar',
                    'candidates.parties:party_id,name,acronym'
                ]);
            }
        ])->findOrFail($id);
        
        return response()->json([
            'success' => true, 
            'data' => new VoterResource($voter)
        ]);
    }

    /**
     * Import voters from CSV
     */
    #[OA\Post(
        path: '/api/v1/voters/import',
        summary: 'Import voters from CSV',
        description: 'Bulk import voters from a CSV file. Requires create-voter permission.',
        security: [['sanctum' => []]],
        tags: ['Voters'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['file'],
                    properties: [
                        new OA\Property(
                            property: 'file',
                            description: 'CSV file to import',
                            type: 'string',
                            format: 'binary'
                        ),
                        new OA\Property(
                            property: 'update_existing',
                            description: 'Whether to update existing voters (by national_id)',
                            type: 'boolean',
                            default: true
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Import processed successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string'),
                        new OA\Property(property: 'imported_count', type: 'integer'),
                        new OA\Property(property: 'updated_count', type: 'integer'),
                        new OA\Property(property: 'failed_count', type: 'integer'),
                        new OA\Property(property: 'errors', type: 'array', items: new OA\Items(type: 'string'))
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function import(Request $request): JsonResponse
    {
        $this->authorize('create', Voter::class);

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240', // 10MB max
        ]);

        $file = $request->file('file');
        $handle = fopen($file->getPathname(), 'r');
        
        if ($handle === false) {
            return response()->json(['success' => false, 'message' => 'Could not open file'], 500);
        }

        $header = fgetcsv($handle); // Assuming first row is header
        // Normalize headers to lower case and trim
        $header = array_map(function($h) {
            return trim(strtolower($h));
        }, $header);

        // Required columns mapping (CSV header -> DB column)
        $requiredColumns = [
            'national_id' => 'national_id',
            'first_name_en' => 'first_name_en',
            'last_name_en' => 'last_name_en'
        ];
        
        // Optional columns mapping
        $optionalColumns = [
            'first_name_ar' => 'first_name_ar',
            'middle_name_ar' => 'middle_name_ar',
            'last_name_ar' => 'last_name_ar',
            'middle_name_en' => 'middle_name_en',
            'dob' => 'dob',
            'gender' => 'gender',
            'religion_community' => 'religion_community', // aka confession
            'confession' => 'religion_community', // alias
            'phone' => 'phone',
            'domicile_district_code' => 'domicile_district_code', // We need to resolve this to ID usually, assuming DB handles code logic or we lookup
            'district_code' => 'domicile_district_code', // alias
            'email' => 'email',
            'disability' => 'disability'
        ];

        // Verify required columns exist
        $missingColumns = [];
        foreach ($requiredColumns as $csvCol => $dbCol) {
            if (!in_array($csvCol, $header)) {
                $missingColumns[] = $csvCol;
            }
        }

        if (!empty($missingColumns)) {
            fclose($handle);
            return response()->json([
                'success' => false, 
                'message' => 'Missing required columns in CSV: ' . implode(', ', $missingColumns)
            ], 422);
        }

        $imported = 0;
        $updated = 0;
        $failed = 0;
        $errors = [];
        $rowNum = 1;

        // Cache district codes to IDs if needed (optimization)
        $districts = \App\Models\District::pluck('district_id', 'code')->toArray();
        
        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            // Map row data to header
            if (count($row) !== count($header)) {
                $failed++;
                $errors[] = "Row $rowNum: Column count mismatch";
                continue;
            }
            
            $rowData = array_combine($header, $row);
            
            // Build attributes
            $attributes = [
                'voter_id' => \Ramsey\Uuid\Uuid::uuid4()->toString(),
                'registration_status' => 'Active', // Default
                'created_at' => now(),
                'updated_at' => now()
            ];

            // Required fields
            foreach ($requiredColumns as $csvCol => $dbCol) {
                $attributes[$dbCol] = $rowData[$csvCol] ?? null;
            }

            // Optional fields
            foreach ($optionalColumns as $csvCol => $dbCol) {
                if (isset($rowData[$csvCol])) {
                    $val = trim($rowData[$csvCol]);
                    if ($val !== '') {
                        $attributes[$dbCol] = $val;
                    }
                }
            }

            // 1. Resolve District
            if (isset($attributes['domicile_district_code'])) {
                $code = strtoupper($attributes['domicile_district_code']);
                if (isset($districts[$code])) {
                    $attributes['domicile_district_id'] = $districts[$code];
                } else {
                    // Try to find by code if not cached (or maybe cache missed)
                    $distId = \App\Models\District::where('code', $code)->value('district_id');
                    if ($distId) {
                        $attributes['domicile_district_id'] = $distId;
                        $districts[$code] = $distId; // cache it
                    }
                }
                unset($attributes['domicile_district_code']);
            }

            // 2. Resolve Gender (M/F standardization)
            if (isset($attributes['gender'])) {
                $g = strtoupper(substr($attributes['gender'], 0, 1));
                if ($g === 'M' || $g === 'F') {
                    $attributes['gender'] = $g;
                }
            }

            // Check existence
            $existing = Voter::where('national_id', $attributes['national_id'])->first();

            try {
                if ($existing) {
                    if ($request->boolean('update_existing', true)) {
                        // Remove immutable fields or generated ones
                        unset($attributes['voter_id']);
                        unset($attributes['created_at']);
                        $existing->update($attributes);
                        $updated++;
                    } else {
                        // Skip
                    }
                } else {
                    Voter::create($attributes);
                    $imported++;
                }
            } catch (\Exception $e) {
                $failed++;
                $errors[] = "Row $rowNum: " . $e->getMessage();
            }
        }

        fclose($handle);

        return response()->json([
            'success' => true,
            'message' => "Import complete. Imported: $imported, Updated: $updated, Failed: $failed",
            'imported_count' => $imported,
            'updated_count' => $updated,
            'failed_count' => $failed,
            'errors' => array_slice($errors, 0, 50) // Limit error output
        ]);
    }
}
