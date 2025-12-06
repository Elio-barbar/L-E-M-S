<?php

namespace App\Http\Controllers\API\V1\Vote;

use App\Http\Controllers\Controller;
use App\Models\VoteBatch;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class VoteBatchController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = VoteBatch::with(['station.center', 'ballot']);

        if ($request->has('station_id')) {
            $query->where('station_id', $request->station_id);
        }

        $batches = $query->orderBy('batch_no')->paginate(20);

        return response()->json($batches);
    }

    public function show(string $id): JsonResponse
    {
        $batch = VoteBatch::with(['station.center.district', 'ballot', 'votes', 'countRecords'])
            ->findOrFail($id);

        return response()->json($batch);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-votes');

        $validated = $request->validate([
            'batch_id' => 'required|uuid|unique:vote_batch,batch_id',
            'station_id' => 'required|uuid|exists:polling_station,station_id',
            'ballot_id' => 'required|uuid|exists:ballot,ballot_id',
            'batch_no' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('vote_batch')->where(function ($query) use ($request) {
                    return $query->where('station_id', $request->station_id);
                }),
            ],
            'sealed_bag_no' => 'nullable|string|max:40|unique:vote_batch,sealed_bag_no',
        ]);

        // Set opened timestamp if not provided
        if (!isset($validated['opened_ts'])) {
            $validated['opened_ts'] = now();
        }

        $batch = VoteBatch::create($validated);

        return response()->json([
            'message' => 'Vote batch created successfully',
            'data' => $batch,
        ], 201);
    }

    public function close(string $id): JsonResponse
    {
        Gate::authorize('manage-votes');

        $batch = VoteBatch::findOrFail($id);

        $batch->update(['closed_ts' => now()]);

        return response()->json([
            'message' => 'Vote batch closed successfully',
            'data' => $batch,
        ]);
    }
}
