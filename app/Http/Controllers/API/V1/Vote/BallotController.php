<?php

namespace App\Http\Controllers\API\V1\Vote;

use App\Http\Controllers\Controller;
use App\Models\Ballot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BallotController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Ballot::with(['election', 'zone']);

        if ($request->has('election_id')) {
            $query->where('election_id', $request->election_id);
        }

        if ($request->has('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        $ballots = $query->paginate(20);

        return response()->json($ballots);
    }

    public function show(string $id): JsonResponse
    {
        $ballot = Ballot::with(['election', 'zone'])->findOrFail($id);

        return response()->json($ballot);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-election');

        $validated = $request->validate([
            'election_id' => 'required|uuid|exists:election,election_id',
            'zone_id' => 'required|uuid|exists:electoral_zone,zone_id',
            'design_version' => 'nullable|integer|min:1',
            'security_features' => 'nullable|string|max:500',
        ]);

        $ballot = Ballot::create($validated);

        return response()->json([
            'message' => 'Ballot created successfully',
            'data' => $ballot,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-election');

        $ballot = Ballot::findOrFail($id);

        $validated = $request->validate([
            'design_version' => 'nullable|integer|min:1',
            'security_features' => 'nullable|string|max:500',
        ]);

        $ballot->update($validated);

        return response()->json([
            'message' => 'Ballot updated successfully',
            'data' => $ballot,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Gate::authorize('manage-election');

        $ballot = Ballot::findOrFail($id);
        $ballot->delete();

        return response()->json([
            'message' => 'Ballot deleted successfully',
        ]);
    }
}
