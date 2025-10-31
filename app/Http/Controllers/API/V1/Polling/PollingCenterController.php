<?php

namespace App\Http\Controllers\API\V1\Polling;

use App\Http\Controllers\Controller;
use App\Http\Requests\Polling\StorePollingCenterRequest;
use App\Http\Requests\Polling\UpdatePollingCenterRequest;
use App\Http\Resources\PollingCenterResource;
use App\Models\PollingCenter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PollingCenterController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $centers = PollingCenter::paginate(25);
        return response()->json(['success' => true, 'data' => PollingCenterResource::collection($centers)]);
    }

    public function show($id): JsonResponse
    {
        $center = PollingCenter::findOrFail($id);
        return response()->json(['success' => true, 'data' => new PollingCenterResource($center)]);
    }

    public function store(StorePollingCenterRequest $request): JsonResponse
    {
        $this->authorize('create', PollingCenter::class);

        $data = $request->validated();
        $data['center_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $center = PollingCenter::create($data);
        return response()->json(['success' => true, 'data' => new PollingCenterResource($center)], 201);
    }

    public function update(UpdatePollingCenterRequest $request, $id): JsonResponse
    {
        $center = PollingCenter::findOrFail($id);
        $this->authorize('update', $center);

        $center->update($request->validated());
        return response()->json(['success' => true, 'data' => new PollingCenterResource($center)]);
    }

    public function destroy($id): JsonResponse
    {
        $center = PollingCenter::findOrFail($id);
        $this->authorize('delete', $center);
        $center->delete();
        return response()->json(['success' => true], 204);
    }
}
