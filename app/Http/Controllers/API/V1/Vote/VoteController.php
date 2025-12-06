<?php

namespace App\Http\Controllers\API\V1\Vote;

use App\Http\Controllers\Controller;
use App\Models\Vote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class VoteController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Vote::with(['batch.station', 'ballot', 'voter', 'list', 'preferentialCandidate']);

        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->has('list_id')) {
            $query->where('list_id', $request->list_id);
        }

        if ($request->has('is_valid')) {
            $query->where('is_valid', $request->boolean('is_valid'));
        }

        $votes = $query->orderBy('recorded_ts', 'desc')->paginate(50);

        return response()->json($votes);
    }

    public function show(string $id): JsonResponse
    {
        $vote = Vote::with([
            'batch.station.center',
            'ballot',
            'voter',
            'list',
            'preferentialCandidate'
        ])->findOrFail($id);

        return response()->json($vote);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('record-vote');

        $validated = $request->validate([
            'batch_id' => 'required|uuid|exists:vote_batch,batch_id',
            'ballot_id' => 'required|uuid|exists:ballot,ballot_id',
            'voter_id' => 'nullable|uuid|exists:voter,voter_id',
            'list_id' => 'nullable|uuid|exists:list,list_id',
            'preferential_candidate_id' => 'nullable|uuid|exists:candidate,candidate_id',
            'is_valid' => 'required|boolean',
            'invalid_reason' => 'nullable|required_if:is_valid,false|string|max:120',
        ]);

        $vote = Vote::create(array_merge($validated, [
            'vote_id' => (string) Str::uuid(),
            'recorded_ts' => now(),
        ]));

        return response()->json([
            'message' => 'Vote recorded successfully',
            'data' => $vote,
        ], 201);
    }

    public function byBatch(string $batchId): JsonResponse
    {
        $votes = Vote::with(['voter', 'list', 'preferentialCandidate'])
            ->where('batch_id', $batchId)
            ->orderBy('recorded_ts')
            ->get();

        return response()->json([
            'data' => $votes,
            'total' => $votes->count(),
            'valid' => $votes->where('is_valid', true)->count(),
            'invalid' => $votes->where('is_valid', false)->count(),
        ]);
    }
}
