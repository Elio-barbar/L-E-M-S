<?php

namespace App\Http\Controllers\API\V1\Debate;

use App\Http\Controllers\Controller;
use App\Models\Debate;
use App\Models\DebateParticipant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class DebateController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Debate::with('participants');

        if ($request->has('election_id')) {
            $query->where('election_id', $request->election_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $debates = $query->orderBy('scheduled_ts', 'desc')->get();
        return response()->json(['data' => $debates, 'total' => $debates->count()]);
    }

    public function show(string $id): JsonResponse
    {
        $debate = Debate::with(['election', 'participants'])->findOrFail($id);
        return response()->json($debate);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-debates');

        $validated = $request->validate([
            'election_id' => 'required|uuid|exists:election,election_id',
            'title' => 'required|string|max:200',
            'scheduled_ts' => 'required|date',
            'venue' => 'nullable|string|max:255',
            'moderator' => 'nullable|string|max:120',
            'broadcast_info' => 'nullable|string',
            'status' => 'required|in:Scheduled,Completed,Cancelled',
            'participants' => 'nullable|array',
            'participants.*.candidate_id' => 'required|uuid|exists:candidate,candidate_id',
            'participants.*.confirmed' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            $participants = $validated['participants'] ?? [];
            unset($validated['participants']);

            $debate = Debate::create($validated);

            foreach ($participants as $participant) {
                DebateParticipant::create([
                    'debate_id' => $debate->debate_id,
                    'candidate_id' => $participant['candidate_id'],
                    'confirmed' => $participant['confirmed'] ?? false,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Debate created successfully',
                'data' => $debate->load('participants'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create debate',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-debates');

        $debate = Debate::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:200',
            'scheduled_ts' => 'sometimes|date',
            'venue' => 'nullable|string|max:255',
            'moderator' => 'nullable|string|max:120',
            'broadcast_info' => 'nullable|string',
            'status' => 'sometimes|in:Scheduled,Completed,Cancelled',
        ]);

        $debate->update($validated);

        return response()->json([
            'message' => 'Debate updated successfully',
            'data' => $debate,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Gate::authorize('manage-debates');

        $debate = Debate::findOrFail($id);
        $debate->delete();

        return response()->json(['message' => 'Debate deleted successfully']);
    }

    public function addParticipant(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-debates');

        $debate = Debate::findOrFail($id);

        $validated = $request->validate([
            'candidate_id' => 'required|uuid|exists:candidate,candidate_id',
            'confirmed' => 'boolean',
        ]);

        $exists = DebateParticipant::where('debate_id', $id)
            ->where('candidate_id', $validated['candidate_id'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Candidate already a participant'], 409);
        }

        $participant = DebateParticipant::create([
            'debate_id' => $id,
            'candidate_id' => $validated['candidate_id'],
            'confirmed' => $validated['confirmed'] ?? false,
        ]);

        return response()->json([
            'message' => 'Participant added successfully',
            'data' => $participant,
        ], 201);
    }

    public function confirmParticipant(string $id, string $candidateId): JsonResponse
    {
        Gate::authorize('manage-debates');

        $participant = DebateParticipant::where('debate_id', $id)
            ->where('candidate_id', $candidateId)
            ->firstOrFail();

        $participant->update(['confirmed' => true]);

        return response()->json([
            'message' => 'Participant confirmed successfully',
            'data' => $participant,
        ]);
    }

    public function removeParticipant(string $id, string $candidateId): JsonResponse
    {
        Gate::authorize('manage-debates');

        $deleted = DebateParticipant::where('debate_id', $id)
            ->where('candidate_id', $candidateId)
            ->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Participant not found'], 404);
        }

        return response()->json(['message' => 'Participant removed successfully']);
    }
}
