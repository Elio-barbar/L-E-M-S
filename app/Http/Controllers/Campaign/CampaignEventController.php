<?php

namespace App\Http\Controllers\Campaign;

use App\Http\Controllers\Controller;
use App\Models\CampaignEvent;
use App\Http\Resources\Campaign\CampaignEventResource;
use Illuminate\Http\Request;
use App\Http\Requests\Campaign\StoreCampaignEventRequest;
use App\Http\Requests\Campaign\UpdateCampaignEventRequest;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Campaign Events', description: 'Campaign event scheduling and management')]
class CampaignEventController extends Controller
{
    #[OA\Get(
        path: '/api/v1/campaign-events',
        summary: 'List campaign events',
        description: 'Retrieve paginated list of campaign events including rallies, meetings, and public appearances',
        security: [['sanctum' => []]],
        tags: ['Campaign Events'],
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
                description: 'Campaign events retrieved successfully',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'event_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'subject_type', type: 'string', example: 'candidate'),
                            new OA\Property(property: 'subject_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'name', type: 'string', example: 'Town Hall Meeting'),
                            new OA\Property(property: 'start_ts', type: 'string', format: 'date-time'),
                            new OA\Property(property: 'end_ts', type: 'string', format: 'date-time'),
                            new OA\Property(property: 'venue', type: 'string', example: 'Beirut City Hall'),
                        ]
                    )
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function index(Request $request)
    {
        $events = CampaignEvent::paginate(15);
        return CampaignEventResource::collection($events);
    }

    #[OA\Get(
        path: '/api/v1/campaign-events/{id}',
        summary: 'Get campaign event details',
        description: 'Retrieve details for a specific campaign event',
        security: [['sanctum' => []]],
        tags: ['Campaign Events'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Event ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Event details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'event_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'name', type: 'string'),
                        new OA\Property(property: 'start_ts', type: 'string', format: 'date-time'),
                        new OA\Property(property: 'end_ts', type: 'string', format: 'date-time'),
                        new OA\Property(property: 'venue', type: 'string'),
                        new OA\Property(property: 'description', type: 'string', nullable: true),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Event not found'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function show($id)
    {
        $event = CampaignEvent::where('event_id', $id)->firstOrFail();
        return new CampaignEventResource($event);
    }

    #[OA\Post(
        path: '/api/v1/campaign-events',
        summary: 'Create campaign event',
        description: 'Schedule a new campaign event with auto-generated event ID. Field mapping: title→name, start_time→start_ts, end_time→end_ts, location→venue',
        security: [['sanctum' => []]],
        tags: ['Campaign Events'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['election_id', 'subject_type', 'subject_id', 'title'],
                properties: [
                    new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                    new OA\Property(property: 'subject_type', type: 'string', example: 'candidate', description: 'Type of organizer'),
                    new OA\Property(property: 'subject_id', type: 'string', format: 'uuid', description: 'Organizer UUID'),
                    new OA\Property(property: 'title', type: 'string', example: 'Town Hall Meeting', description: 'Mapped to name column'),
                    new OA\Property(property: 'start_time', type: 'string', format: 'date-time', example: '2024-03-15T18:00:00Z', description: 'Mapped to start_ts'),
                    new OA\Property(property: 'end_time', type: 'string', format: 'date-time', example: '2024-03-15T20:00:00Z', description: 'Mapped to end_ts'),
                    new OA\Property(property: 'location', type: 'string', example: 'Beirut City Hall', description: 'Mapped to venue'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Campaign event created successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'event_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'name', type: 'string'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreCampaignEventRequest $request)
    {
        $data = $request->validated();

        // map API fields to DB column names
        $payload = [
            'event_id' => (string) \Illuminate\Support\Str::uuid(),
            'election_id' => $data['election_id'],
            'subject_type' => $data['subject_type'],
            'subject_id' => $data['subject_id'],
            'name' => $data['title'] ?? ($data['name'] ?? null),
            'start_ts' => $data['start_time'] ?? null,
            'end_ts' => $data['end_time'] ?? null,
            'venue' => $data['location'] ?? null,
        ];

        $event = CampaignEvent::create($payload);

        return new CampaignEventResource($event);
    }

    #[OA\Put(
        path: '/api/v1/campaign-events/{id}',
        summary: 'Update campaign event',
        description: 'Update campaign event details with policy authorization',
        security: [['sanctum' => []]],
        tags: ['Campaign Events'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Event ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string', description: 'Mapped to name'),
                    new OA\Property(property: 'start_time', type: 'string', format: 'date-time', description: 'Mapped to start_ts'),
                    new OA\Property(property: 'end_time', type: 'string', format: 'date-time', description: 'Mapped to end_ts'),
                    new OA\Property(property: 'location', type: 'string', description: 'Mapped to venue'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Campaign event updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'event_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'name', type: 'string'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Event not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires update permission'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(UpdateCampaignEventRequest $request, $id)
    {
        $event = CampaignEvent::where('event_id', $id)->firstOrFail();
        $data = $request->validated();

        $payload = [];
        if (isset($data['title'])) $payload['name'] = $data['title'];
        if (isset($data['start_time'])) $payload['start_ts'] = $data['start_time'];
        if (isset($data['end_time'])) $payload['end_ts'] = $data['end_time'];
        if (isset($data['location'])) $payload['venue'] = $data['location'];
        if (isset($data['description'])) $payload['description'] = $data['description'];

        $this->authorize('update', $event);
        $event->update($payload);
        return new CampaignEventResource($event);
    }

    #[OA\Delete(
        path: '/api/v1/campaign-events/{id}',
        summary: 'Delete campaign event',
        description: 'Cancel and remove a campaign event',
        security: [['sanctum' => []]],
        tags: ['Campaign Events'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Event ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Campaign event deleted successfully'
            ),
            new OA\Response(response: 404, description: 'Event not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires delete permission'),
        ]
    )]
    public function destroy($id)
    {
        $event = CampaignEvent::where('event_id', $id)->firstOrFail();
        $this->authorize('delete', $event);
        $event->delete();
        return response()->noContent();
    }
}
