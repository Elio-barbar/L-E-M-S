<?php

namespace App\Http\Controllers\API\V1\Count;

use App\Http\Controllers\Controller;
use App\Models\CountRecord;
use App\Models\CountListTotal;
use App\Models\CountCandidateTotal;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class CountRecordController extends Controller
{
    /**
     * List all count records with filters
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'election_id' => 'sometimes|uuid|exists:election,election_id',
            'zone_id' => 'sometimes|uuid|exists:electoral_zone,zone_id',
            'station_id' => 'sometimes|uuid|exists:polling_station,station_id',
            'status' => 'sometimes|in:Pending,Verified,Discrepancy',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        $query = CountRecord::with(['batch.station.center', 'countedByStaff', 'listTotals', 'candidateTotals']);

        if ($request->has('station_id')) {
            $query->whereHas('batch', function ($q) use ($request) {
                $q->where('station_id', $request->station_id);
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $perPage = $request->input('per_page', 20);
        $counts = $query->orderBy('count_date', 'desc')->paginate($perPage);

        return response()->json($counts);
    }

    /**
     * Get specific count record details
     */
    public function show(string $id): JsonResponse
    {
        $count = CountRecord::with([
            'batch.station.center.district',
            'countedByStaff',
            'listTotals.list',
            'candidateTotals.candidate'
        ])->findOrFail($id);

        return response()->json($count);
    }

    /**
     * Submit new count record with list and candidate totals
     */
    public function store(Request $request): JsonResponse
    {
        Gate::authorize('submit-count');

        $validated = $request->validate([
            'batch_id' => 'required|uuid|exists:vote_batch,batch_id|unique:count_record,batch_id',
            'counted_by_staff_id' => 'required|uuid|exists:staff,staff_id',
            'count_date' => 'required|date',
            'remarks' => 'nullable|string|max:500',
            'signed_protocol_url' => 'nullable|url|max:250',
            'list_totals' => 'required|array|min:1',
            'list_totals.*.list_id' => 'required|uuid|exists:list,list_id',
            'list_totals.*.vote_count' => 'required|integer|min:0',
            'candidate_totals' => 'required|array|min:1',
            'candidate_totals.*.candidate_id' => 'required|uuid|exists:candidate,candidate_id',
            'candidate_totals.*.vote_count' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Create count record
            $countRecord = CountRecord::create([
                'batch_id' => $validated['batch_id'],
                'counted_by_staff_id' => $validated['counted_by_staff_id'],
                'count_ts' => now(),
                'count_date' => $validated['count_date'],
                'remarks' => $validated['remarks'] ?? null,
                'signed_protocol_url' => $validated['signed_protocol_url'] ?? null,
                'status' => 'Pending',
            ]);

            // Create list totals
            foreach ($validated['list_totals'] as $listTotal) {
                CountListTotal::create([
                    'count_id' => $countRecord->count_id,
                    'list_id' => $listTotal['list_id'],
                    'vote_count' => $listTotal['vote_count'],
                ]);
            }

            // Create candidate totals
            foreach ($validated['candidate_totals'] as $candidateTotal) {
                CountCandidateTotal::create([
                    'count_id' => $countRecord->count_id,
                    'candidate_id' => $candidateTotal['candidate_id'],
                    'vote_count' => $candidateTotal['vote_count'],
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Count record submitted successfully',
                'data' => $countRecord->load(['listTotals', 'candidateTotals']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to submit count record',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update count record before verification
     */
    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('submit-count');

        $countRecord = CountRecord::findOrFail($id);

        if ($countRecord->status !== 'Pending') {
            return response()->json([
                'message' => 'Cannot update count record that is already verified or disputed',
            ], 403);
        }

        $validated = $request->validate([
            'remarks' => 'nullable|string|max:500',
            'signed_protocol_url' => 'nullable|url|max:250',
            'list_totals' => 'sometimes|array|min:1',
            'list_totals.*.list_id' => 'required|uuid|exists:list,list_id',
            'list_totals.*.vote_count' => 'required|integer|min:0',
            'candidate_totals' => 'sometimes|array|min:1',
            'candidate_totals.*.candidate_id' => 'required|uuid|exists:candidate,candidate_id',
            'candidate_totals.*.vote_count' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            $countRecord->update([
                'remarks' => $validated['remarks'] ?? $countRecord->remarks,
                'signed_protocol_url' => $validated['signed_protocol_url'] ?? $countRecord->signed_protocol_url,
            ]);

            if (isset($validated['list_totals'])) {
                CountListTotal::where('count_id', $countRecord->count_id)->delete();
                foreach ($validated['list_totals'] as $listTotal) {
                    CountListTotal::create([
                        'count_id' => $countRecord->count_id,
                        'list_id' => $listTotal['list_id'],
                        'vote_count' => $listTotal['vote_count'],
                    ]);
                }
            }

            if (isset($validated['candidate_totals'])) {
                CountCandidateTotal::where('count_id', $countRecord->count_id)->delete();
                foreach ($validated['candidate_totals'] as $candidateTotal) {
                    CountCandidateTotal::create([
                        'count_id' => $countRecord->count_id,
                        'candidate_id' => $candidateTotal['candidate_id'],
                        'vote_count' => $candidateTotal['vote_count'],
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Count record updated successfully',
                'data' => $countRecord->fresh(['listTotals', 'candidateTotals']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update count record',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Verify count record
     */
    public function verify(string $id): JsonResponse
    {
        Gate::authorize('verify-count');

        $countRecord = CountRecord::findOrFail($id);

        if ($countRecord->status === 'Verified') {
            return response()->json([
                'message' => 'Count record is already verified',
            ], 400);
        }

        $countRecord->update(['status' => 'Verified']);

        return response()->json([
            'message' => 'Count record verified successfully',
            'data' => $countRecord,
        ]);
    }

    /**
     * Mark count record as having discrepancy
     */
    public function dispute(Request $request, string $id): JsonResponse
    {
        Gate::authorize('verify-count');

        $validated = $request->validate([
            'remarks' => 'required|string|max:500',
        ]);

        $countRecord = CountRecord::findOrFail($id);

        $countRecord->update([
            'status' => 'Discrepancy',
            'remarks' => $validated['remarks'],
        ]);

        return response()->json([
            'message' => 'Count record marked as discrepancy',
            'data' => $countRecord,
        ]);
    }

    /**
     * Get pending verification counts
     */
    public function pending(Request $request): JsonResponse
    {
        Gate::authorize('verify-count');

        $query = CountRecord::with(['batch.station.center', 'countedByStaff'])
            ->where('status', 'Pending');

        if ($request->has('zone_id')) {
            $query->whereHas('batch.station.center.district.zones', function ($q) use ($request) {
                $q->where('zone_id', $request->zone_id);
            });
        }

        $counts = $query->orderBy('count_date', 'asc')->get();

        return response()->json([
            'data' => $counts,
            'total' => $counts->count(),
        ]);
    }

    /**
     * Get counts for specific zone
     */
    public function byZone(string $zoneId): JsonResponse
    {
        $counts = CountRecord::with(['batch.station.center', 'countedByStaff', 'listTotals', 'candidateTotals'])
            ->whereHas('batch.station.center.district.zones', function ($q) use ($zoneId) {
                $q->where('zone_id', $zoneId);
            })
            ->orderBy('count_date', 'desc')
            ->get();

        return response()->json([
            'data' => $counts,
            'total' => $counts->count(),
        ]);
    }

    /**
     * Get counts for specific station
     */
    public function byStation(string $stationId): JsonResponse
    {
        $counts = CountRecord::with(['batch', 'countedByStaff', 'listTotals', 'candidateTotals'])
            ->whereHas('batch', function ($q) use ($stationId) {
                $q->where('station_id', $stationId);
            })
            ->orderBy('count_date', 'desc')
            ->get();

        return response()->json([
            'data' => $counts,
            'total' => $counts->count(),
        ]);
    }

    /**
     * Batch CSV upload for count totals
     */
    public function batchUpload(Request $request): JsonResponse
    {
        Gate::authorize('submit-count');

        $validated = $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:10240',
            'batch_id' => 'required|uuid|exists:vote_batch,batch_id',
            'counted_by_staff_id' => 'required|uuid|exists:staff,staff_id',
        ]);

        // Parse CSV and create count records
        // Implementation depends on CSV format
        // This is a placeholder

        return response()->json([
            'message' => 'Batch upload functionality - to be implemented based on CSV format',
        ], 501);
    }
}
