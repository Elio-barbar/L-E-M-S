<?php

namespace App\Http\Controllers\API\V1\Voter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Voter\StoreVoterRequest;
use App\Http\Requests\Voter\UpdateVoterRequest;
use App\Http\Resources\VoterResource;
use App\Models\Voter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoterController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $voters = Voter::paginate(25);
        return response()->json(['success' => true, 'data' => VoterResource::collection($voters)]);
    }

    public function show($id): JsonResponse
    {
        $voter = Voter::findOrFail($id);
        return response()->json(['success' => true, 'data' => new VoterResource($voter)]);
    }

    public function store(StoreVoterRequest $request): JsonResponse
    {
        $this->authorize('create', Voter::class);

        $data = $request->validated();
        $data['voter_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $voter = Voter::create($data);

        return response()->json(['success' => true, 'data' => new VoterResource($voter)], 201);
    }

    public function update(UpdateVoterRequest $request, $id): JsonResponse
    {
        $voter = Voter::findOrFail($id);
        $this->authorize('update', $voter);

        $voter->update($request->validated());

        return response()->json(['success' => true, 'data' => new VoterResource($voter)]);
    }

    public function destroy($id): JsonResponse
    {
        $voter = Voter::findOrFail($id);
        $this->authorize('delete', $voter);
        $voter->delete();
        return response()->json(['success' => true], 204);
    }
}
