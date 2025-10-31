<?php

namespace App\Http\Controllers\API\V1\Candidate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Candidate\StoreCandidateRequest;
use App\Http\Requests\Candidate\UpdateCandidateRequest;
use App\Http\Resources\CandidateResource;
use App\Models\Candidate;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class CandidateController extends Controller
{
    public function index(): JsonResponse
    {
        $items = Candidate::paginate(25);
        return response()->json(['success' => true, 'data' => CandidateResource::collection($items)]);
    }

    public function show(string $id): JsonResponse
    {
        $candidate = Candidate::findOrFail($id);
        return response()->json(['success' => true, 'data' => new CandidateResource($candidate)]);
    }

    public function store(StoreCandidateRequest $request): JsonResponse
    {
        $this->authorize('create', Candidate::class);

        $data = $request->validated();
        $data['candidate_id'] = (string) Str::uuid();

        $candidate = Candidate::create($data);
        return response()->json(['success' => true, 'data' => new CandidateResource($candidate)], 201);
    }

    public function update(UpdateCandidateRequest $request, string $id): JsonResponse
    {
        $candidate = Candidate::findOrFail($id);
        $this->authorize('update', $candidate);

        $candidate->update($request->validated());
        return response()->json(['success' => true, 'data' => new CandidateResource($candidate)]);
    }

    public function destroy(string $id): JsonResponse
    {
        $candidate = Candidate::findOrFail($id);
        $this->authorize('delete', $candidate);
        $candidate->delete();
        return response()->json(['success' => true], 204);
    }
}
