<?php

namespace App\Http\Controllers\Campaign;

use App\Http\Controllers\Controller;
use App\Models\CampaignEvent;
use App\Http\Resources\Campaign\CampaignEventResource;
use Illuminate\Http\Request;
use App\Http\Requests\Campaign\StoreCampaignEventRequest;
use App\Http\Requests\Campaign\UpdateCampaignEventRequest;

class CampaignEventController extends Controller
{
    public function index(Request $request)
    {
        $events = CampaignEvent::paginate(15);
        return CampaignEventResource::collection($events);
    }

    public function show($id)
    {
        $event = CampaignEvent::where('event_id', $id)->firstOrFail();
        return new CampaignEventResource($event);
    }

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

    public function destroy($id)
    {
        $event = CampaignEvent::where('event_id', $id)->firstOrFail();
        $this->authorize('delete', $event);
        $event->delete();
        return response()->noContent();
    }
}
