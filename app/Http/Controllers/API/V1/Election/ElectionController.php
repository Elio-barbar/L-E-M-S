<?php

namespace App\Http\Controllers\API\V1\Election;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Election;
use App\Http\Resources\ElectionResource;
use App\Http\Requests\Election\StoreElectionRequest;
use App\Http\Requests\Election\UpdateElectionRequest;
use Illuminate\Support\Facades\Gate;

class ElectionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $elections = Election::paginate(15);

        return response()->json(['success' => true, 'data' => ElectionResource::collection($elections)]);
    }

    public function show(string $id): JsonResponse
    {
        $election = Election::findOrFail($id);

        return response()->json(['success' => true, 'data' => new ElectionResource($election)]);
    }

    public function store(StoreElectionRequest $request): JsonResponse
    {
        // authorize
        if (!Gate::allows('manage', Election::class)) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $data = $request->validated();
        $data['election_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();
        $election = Election::create($data);

        return response()->json(['success' => true, 'data' => new ElectionResource($election)], 201);
    }

    public function update(UpdateElectionRequest $request, string $id): JsonResponse
    {
        $election = Election::findOrFail($id);

        if (!Gate::forUser($request->user())->allows('manage', $election)) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $election->update($request->validated());

        return response()->json(['success' => true, 'data' => new ElectionResource($election)]);
    }

    public function destroy(string $id): JsonResponse
    {
        $election = Election::findOrFail($id);

        if (!Gate::forUser(request()->user())->allows('manage', $election)) {
            return response()->json(['success' => false, 'message' => 'Forbidden'], 403);
        }

        $election->delete();

        return response()->json(['success' => true]);
    }
}
