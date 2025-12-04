<?php

namespace App\Http\Controllers\API\V1\Polling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Polling\StorePollingStationRequest;
use App\Http\Requests\Polling\UpdatePollingStationRequest;
use App\Http\Resources\PollingStationResource;
use App\Models\PollingStation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Polling Stations', description: 'Polling station management')]
class PollingStationController extends Controller
{
    #[OA\Get(
        path: '/api/v1/polling-stations',
        summary: 'List polling stations',
        description: 'Retrieve paginated list of polling stations',
        security: [['sanctum' => []]],
        tags: ['Polling Stations'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'Page number',
                schema: new OA\Schema(type: 'integer', default: 1, example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Polling stations retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'station_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'station_code', type: 'string', example: 'PS-001'),
                                    new OA\Property(property: 'station_name', type: 'string', example: 'Beirut Central Station'),
                                    new OA\Property(property: 'address', type: 'string'),
                                    new OA\Property(property: 'capacity', type: 'integer', example: 500),
                                ]
                            )
                        ),
                    ]
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $stations = PollingStation::with('center')->paginate(25);
        return response()->json(['success' => true, 'data' => PollingStationResource::collection($stations)]);
    }

    #[OA\Get(
        path: '/api/v1/polling-stations/{id}',
        summary: 'Get polling station details',
        description: 'Retrieve details for a specific polling station',
        security: [['sanctum' => []]],
        tags: ['Polling Stations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Station ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Polling station details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'station_id', type: 'string', format: 'uuid'),
                                new OA\Property(property: 'station_code', type: 'string'),
                                new OA\Property(property: 'station_name', type: 'string'),
                                new OA\Property(property: 'address', type: 'string'),
                                new OA\Property(property: 'capacity', type: 'integer'),
                            ]
                        ),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Polling station not found'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function show($id): JsonResponse
    {
        $station = PollingStation::findOrFail($id);
        return response()->json(['success' => true, 'data' => new PollingStationResource($station)]);
    }

    #[OA\Post(
        path: '/api/v1/polling-stations',
        summary: 'Create polling station',
        description: 'Register a new polling station with auto-generated station ID',
        security: [['sanctum' => []]],
        tags: ['Polling Stations'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['station_code', 'station_name', 'address'],
                properties: [
                    new OA\Property(property: 'station_code', type: 'string', example: 'PS-001', description: 'Unique station code'),
                    new OA\Property(property: 'station_name', type: 'string', maxLength: 255, example: 'Beirut Central Station'),
                    new OA\Property(property: 'address', type: 'string', example: 'Hamra Street, Beirut'),
                    new OA\Property(property: 'capacity', type: 'integer', example: 500, description: 'Maximum voter capacity'),
                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Polling station created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 403, description: 'Forbidden - requires create permission'),
        ]
    )]
    public function store(StorePollingStationRequest $request): JsonResponse
    {
        $this->authorize('create', PollingStation::class);

        $data = $request->validated();
        $data['station_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $station = PollingStation::create($data);
        return response()->json(['success' => true, 'data' => new PollingStationResource($station)], 201);
    }

    #[OA\Put(
        path: '/api/v1/polling-stations/{id}',
        summary: 'Update polling station',
        description: 'Update polling station information',
        security: [['sanctum' => []]],
        tags: ['Polling Stations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Station ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'station_code', type: 'string'),
                    new OA\Property(property: 'station_name', type: 'string', maxLength: 255),
                    new OA\Property(property: 'address', type: 'string'),
                    new OA\Property(property: 'capacity', type: 'integer'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Polling station updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', type: 'object'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Polling station not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires update permission'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(UpdatePollingStationRequest $request, $id): JsonResponse
    {
        $station = PollingStation::findOrFail($id);
        $this->authorize('update', $station);

        $station->update($request->validated());
        return response()->json(['success' => true, 'data' => new PollingStationResource($station)]);
    }

    #[OA\Delete(
        path: '/api/v1/polling-stations/{id}',
        summary: 'Delete polling station',
        description: 'Remove a polling station from the system',
        security: [['sanctum' => []]],
        tags: ['Polling Stations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Station ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Polling station deleted successfully'
            ),
            new OA\Response(response: 404, description: 'Polling station not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires delete permission'),
        ]
    )]
    public function destroy($id): JsonResponse
    {
        $station = PollingStation::findOrFail($id);
        $this->authorize('delete', $station);
        $station->delete();
        return response()->json(['success' => true], 204);
    }
}
