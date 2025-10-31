<?php

namespace App\Http\Controllers\API\V1\Polling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Polling\StorePollingStationRequest;
use App\Http\Requests\Polling\UpdatePollingStationRequest;
use App\Http\Resources\PollingStationResource;
use App\Models\PollingStation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PollingStationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $stations = PollingStation::paginate(25);
        return response()->json(['success' => true, 'data' => PollingStationResource::collection($stations)]);
    }

    public function show($id): JsonResponse
    {
        $station = PollingStation::findOrFail($id);
        return response()->json(['success' => true, 'data' => new PollingStationResource($station)]);
    }

    public function store(StorePollingStationRequest $request): JsonResponse
    {
        $this->authorize('create', PollingStation::class);

        $data = $request->validated();
        $data['station_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $station = PollingStation::create($data);
        return response()->json(['success' => true, 'data' => new PollingStationResource($station)], 201);
    }

    public function update(UpdatePollingStationRequest $request, $id): JsonResponse
    {
        $station = PollingStation::findOrFail($id);
        $this->authorize('update', $station);

        $station->update($request->validated());
        return response()->json(['success' => true, 'data' => new PollingStationResource($station)]);
    }

    public function destroy($id): JsonResponse
    {
        $station = PollingStation::findOrFail($id);
        $this->authorize('delete', $station);
        $station->delete();
        return response()->json(['success' => true], 204);
    }
}
