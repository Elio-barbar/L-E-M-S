<?php

namespace App\Http\Controllers\API\V1\Party;

use App\Http\Controllers\Controller;
use App\Models\Alliance;
use App\Models\PartyAlliance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class AllianceController extends Controller
{
    public function index(): JsonResponse
    {
        $alliances = Alliance::with('parties')->get();
        return response()->json(['data' => $alliances, 'total' => $alliances->count()]);
    }

    public function show(string $id): JsonResponse
    {
        $alliance = Alliance::with(['parties', 'lists'])->findOrFail($id);
        return response()->json($alliance);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-alliances');

        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:alliance,code',
            'name_ar' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'formed_date' => 'nullable|date',
            'agreement_terms' => 'nullable|string',
            'status' => 'required|in:Active,Inactive,Dissolved',
            'parties' => 'required|array|min:2',
            'parties.*' => 'uuid|exists:party,party_id',
        ]);

        try {
            DB::beginTransaction();

            $alliance = Alliance::create([
                'code' => $validated['code'],
                'name_ar' => $validated['name_ar'],
                'name_en' => $validated['name_en'],
                'formed_date' => $validated['formed_date'] ?? null,
                'agreement_terms' => $validated['agreement_terms'] ?? null,
                'status' => $validated['status'],
            ]);

            // Attach parties
            foreach ($validated['parties'] as $partyId) {
                PartyAlliance::create([
                    'party_id' => $partyId,
                    'alliance_id' => $alliance->alliance_id,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Alliance created successfully',
                'data' => $alliance->load('parties'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create alliance',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-alliances');

        $alliance = Alliance::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|string|max:20|unique:alliance,code,' . $id . ',alliance_id',
            'name_ar' => 'sometimes|string|max:120',
            'name_en' => 'sometimes|string|max:120',
            'formed_date' => 'nullable|date',
            'agreement_terms' => 'nullable|string',
            'status' => 'sometimes|in:Active,Inactive,Dissolved',
            'parties' => 'sometimes|array|min:2',
            'parties.*' => 'uuid|exists:party,party_id',
        ]);

        try {
            DB::beginTransaction();

            $alliance->update($validated);

            if (isset($validated['parties'])) {
                // Remove existing associations
                PartyAlliance::where('alliance_id', $id)->delete();
                
                // Add new associations
                foreach ($validated['parties'] as $partyId) {
                    PartyAlliance::create([
                        'party_id' => $partyId,
                        'alliance_id' => $id,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'message' => 'Alliance updated successfully',
                'data' => $alliance->fresh('parties'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update alliance',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(string $id): JsonResponse
    {
        Gate::authorize('manage-alliances');

        $alliance = Alliance::findOrFail($id);
        $alliance->delete();

        return response()->json(['message' => 'Alliance deleted successfully']);
    }

    public function addParty(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-alliances');

        $alliance = Alliance::findOrFail($id);

        $validated = $request->validate([
            'party_id' => 'required|uuid|exists:party,party_id',
        ]);

        // Check if party already in alliance
        $exists = PartyAlliance::where('alliance_id', $id)
            ->where('party_id', $validated['party_id'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Party already in alliance'], 409);
        }

        PartyAlliance::create([
            'party_id' => $validated['party_id'],
            'alliance_id' => $id,
        ]);

        return response()->json([
            'message' => 'Party added to alliance successfully',
            'data' => $alliance->fresh('parties'),
        ]);
    }

    public function removeParty(string $id, string $partyId): JsonResponse
    {
        Gate::authorize('manage-alliances');

        $deleted = PartyAlliance::where('alliance_id', $id)
            ->where('party_id', $partyId)
            ->delete();

        if (!$deleted) {
            return response()->json(['message' => 'Party not found in alliance'], 404);
        }

        return response()->json(['message' => 'Party removed from alliance successfully']);
    }
}
