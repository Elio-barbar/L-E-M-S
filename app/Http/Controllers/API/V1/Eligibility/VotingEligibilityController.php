<?php

namespace App\Http\Controllers\API\V1\Eligibility;

use App\Http\Controllers\Controller;
use App\Http\Requests\Eligibility\StoreVotingEligibilityRequest;
use App\Http\Requests\Eligibility\UpdateVotingEligibilityRequest;
use App\Http\Resources\VotingEligibilityResource;
use App\Models\VotingEligibility;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VotingEligibilityController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $items = VotingEligibility::with('voter')->paginate(25);
        return response()->json(['success' => true, 'data' => VotingEligibilityResource::collection($items)]);
    }

    public function show($id): JsonResponse
    {
        $item = VotingEligibility::findOrFail($id);
        return response()->json(['success' => true, 'data' => new VotingEligibilityResource($item)]);
    }

    public function store(StoreVotingEligibilityRequest $request): JsonResponse
    {
        $this->authorize('create', VotingEligibility::class);

        $data = $request->validated();
        $data['elig_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $item = VotingEligibility::create($data);

        return response()->json(['success' => true, 'data' => new VotingEligibilityResource($item)], 201);
    }

    public function update(UpdateVotingEligibilityRequest $request, $id): JsonResponse
    {
        $item = VotingEligibility::findOrFail($id);
        $this->authorize('update', $item);

        $item->update($request->validated());
        return response()->json(['success' => true, 'data' => new VotingEligibilityResource($item)]);
    }

    public function destroy($id): JsonResponse
    {
        $item = VotingEligibility::findOrFail($id);
        $this->authorize('delete', $item);
        $item->delete();
        return response()->json(['success' => true], 204);
    }
}
