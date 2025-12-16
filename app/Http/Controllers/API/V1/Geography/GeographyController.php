<?php

namespace App\Http\Controllers\API\V1\Geography;

use App\Http\Controllers\Controller;
use App\Models\Governorate;
use App\Models\District;
use App\Models\ElectoralZone;
use App\Models\ZoneCommunitySeat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class GeographyController extends Controller
{
    // ==================== GOVERNORATES ====================
    
    public function indexGovernorates(): JsonResponse
    {
        $governorates = Governorate::with('districts')->get();
        return response()->json(['data' => $governorates, 'total' => $governorates->count()]);
    }

    public function showGovernorate(string $id): JsonResponse
    {
        $governorate = Governorate::with(['districts.cities'])->findOrFail($id);
        return response()->json($governorate);
    }

    public function storeGovernorate(Request $request): JsonResponse
    {
        Gate::authorize('manage-geography');

        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:governorate,code',
            'name_ar' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
        ]);

        $governorate = Governorate::create($validated);

        return response()->json([
            'message' => 'Governorate created successfully',
            'data' => $governorate,
        ], 201);
    }

    public function updateGovernorate(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-geography');

        $governorate = Governorate::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|string|max:10|unique:governorate,code,' . $id . ',gov_id',
            'name_ar' => 'sometimes|string|max:100',
            'name_en' => 'sometimes|string|max:100',
        ]);

        $governorate->update($validated);

        return response()->json([
            'message' => 'Governorate updated successfully',
            'data' => $governorate,
        ]);
    }

    public function destroyGovernorate(string $id): JsonResponse
    {
        Gate::authorize('manage-geography');

        $governorate = Governorate::findOrFail($id);
        $governorate->delete();

        return response()->json(['message' => 'Governorate deleted successfully']);
    }

    // ==================== DISTRICTS ====================
    
    public function indexDistricts(Request $request): JsonResponse
    {
        $query = District::with('governorate');

        if ($request->has('gov_id')) {
            $query->where('gov_id', $request->gov_id);
        }

        $districts = $query->get();
        return response()->json(['data' => $districts, 'total' => $districts->count()]);
    }

    public function showDistrict(string $id): JsonResponse
    {
        $district = District::with(['governorate', 'cities', 'zones'])->findOrFail($id);
        return response()->json($district);
    }

    public function storeDistrict(Request $request): JsonResponse
    {
        Gate::authorize('manage-geography');

        $validated = $request->validate([
            'gov_id' => 'required|uuid|exists:governorate,gov_id',
            'code' => 'required|string|max:10|unique:district,code',
            'name_ar' => 'required|string|max:100',
            'name_en' => 'required|string|max:100',
        ]);

        $district = District::create($validated);

        return response()->json([
            'message' => 'District created successfully',
            'data' => $district,
        ], 201);
    }

    public function updateDistrict(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-geography');

        $district = District::findOrFail($id);

        $validated = $request->validate([
            'gov_id' => 'sometimes|uuid|exists:governorate,gov_id',
            'code' => 'sometimes|string|max:10|unique:district,code,' . $id . ',district_id',
            'name_ar' => 'sometimes|string|max:100',
            'name_en' => 'sometimes|string|max:100',
        ]);

        $district->update($validated);

        return response()->json([
            'message' => 'District updated successfully',
            'data' => $district,
        ]);
    }

    public function destroyDistrict(string $id): JsonResponse
    {
        Gate::authorize('manage-geography');

        $district = District::findOrFail($id);
        $district->delete();

        return response()->json(['message' => 'District deleted successfully']);
    }

    // ==================== ELECTORAL ZONES ====================
    
    public function indexZones(): JsonResponse
    {
        $zones = ElectoralZone::with(['communitySeats', 'districts'])->get();
        return response()->json(['data' => $zones, 'total' => $zones->count()]);
    }

    public function showZone(string $id): JsonResponse
    {
        $zone = ElectoralZone::with([
            'communitySeats', 
            'districts.governorate', 
            'districts.cities',
            'districts.pollingCenters.pollingStations',
            'lists.candidates'
        ])->findOrFail($id);
        
        // Count voters in zone (via district) - this is the total voter population
        $totalVoters = DB::table('voter')
            ->join('district', 'voter.domicile_district_id', '=', 'district.district_id')
            ->join('zone_district', 'district.district_id', '=', 'zone_district.district_id')
            ->where('zone_district.zone_id', $id)
            ->count();

        // Count registered voters (voters assigned to polling stations)
        $registeredVoters = DB::table('registration')
            ->join('polling_station', 'registration.station_id', '=', 'polling_station.station_id')
            ->join('polling_center', 'polling_station.center_id', '=', 'polling_center.center_id')
            ->join('district', 'polling_center.district_id', '=', 'district.district_id')
            ->join('zone_district', 'district.district_id', '=', 'zone_district.district_id')
            ->where('zone_district.zone_id', $id)
            ->count();

        $candidatesCount = DB::table('list_candidate')
            ->join('list', 'list_candidate.list_id', '=', 'list.list_id')
            ->where('list.zone_id', $id)
            ->count();

        $pollingStationsCount = DB::table('polling_station')
            ->join('polling_center', 'polling_station.center_id', '=', 'polling_center.center_id')
            ->join('district', 'polling_center.district_id', '=', 'district.district_id')
            ->join('zone_district', 'district.district_id', '=', 'zone_district.district_id')
            ->where('zone_district.zone_id', $id)
            ->count();

        // Sentiment breakdown for voters in this zone
        $sentimentStats = DB::table('voter_opinion')
            ->join('voter', 'voter_opinion.voter_id', '=', 'voter.voter_id')
            ->join('district', 'voter.domicile_district_id', '=', 'district.district_id')
            ->join('zone_district', 'district.district_id', '=', 'zone_district.district_id')
            ->where('zone_district.zone_id', $id)
            ->selectRaw('sentiment, COUNT(*) as count')
            ->groupBy('sentiment')
            ->pluck('count', 'sentiment')
            ->toArray();

        $data = $zone->toArray();
        $data['total_voters'] = $totalVoters;
        $data['registered_voters'] = $registeredVoters;
        $data['candidates_count'] = $candidatesCount;
        $data['polling_stations_count'] = $pollingStationsCount;
        $data['sentiment_stats'] = $sentimentStats;

        return response()->json($data);
    }

    public function storeZone(Request $request): JsonResponse
    {
        Gate::authorize('manage-geography');

        $validated = $request->validate([
            'code' => 'required|string|max:10|unique:electoral_zone,code',
            'name_ar' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'seats_total' => 'required|integer|min:1|max:50',
            'diaspora_allowed' => 'required|boolean',
            'districts' => 'required|array|min:1',
            'districts.*' => 'uuid|exists:district,district_id',
        ]);

        try {
            DB::beginTransaction();

            $zone = ElectoralZone::create([
                'code' => $validated['code'],
                'name_ar' => $validated['name_ar'],
                'name_en' => $validated['name_en'],
                'seats_total' => $validated['seats_total'],
                'diaspora_allowed' => $validated['diaspora_allowed'],
            ]);

            // Attach districts
            $zone->districts()->attach($validated['districts']);

            DB::commit();

            return response()->json([
                'message' => 'Electoral zone created successfully',
                'data' => $zone->load(['districts', 'communitySeats']),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create zone',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateZone(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-geography');

        $zone = ElectoralZone::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|string|max:10|unique:electoral_zone,code,' . $id . ',zone_id',
            'name_ar' => 'sometimes|string|max:120',
            'name_en' => 'sometimes|string|max:120',
            'seats_total' => 'sometimes|integer|min:1|max:50',
            'diaspora_allowed' => 'sometimes|boolean',
            'districts' => 'sometimes|array|min:1',
            'districts.*' => 'uuid|exists:district,district_id',
        ]);

        try {
            DB::beginTransaction();

            $zone->update($validated);

            if (isset($validated['districts'])) {
                $zone->districts()->sync($validated['districts']);
            }

            DB::commit();

            return response()->json([
                'message' => 'Electoral zone updated successfully',
                'data' => $zone->fresh(['districts', 'communitySeats']),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update zone',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroyZone(string $id): JsonResponse
    {
        Gate::authorize('manage-geography');

        $zone = ElectoralZone::findOrFail($id);
        $zone->delete();

        return response()->json(['message' => 'Electoral zone deleted successfully']);
    }

    // ==================== COMMUNITY SEATS ====================
    
    public function indexCommunitySeats(Request $request): JsonResponse
    {
        $query = ZoneCommunitySeat::with('zone');

        if ($request->has('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        $communitySeats = $query->get();
        return response()->json(['data' => $communitySeats, 'total' => $communitySeats->count()]);
    }

    public function showCommunitySeat(string $id): JsonResponse
    {
        $communitySeat = ZoneCommunitySeat::with('zone')->findOrFail($id);
        return response()->json($communitySeat);
    }

    public function storeCommunitySeat(Request $request): JsonResponse
    {
        Gate::authorize('manage-geography');

        $validated = $request->validate([
            'zone_id' => 'required|uuid|exists:electoral_zone,zone_id',
            'community_name' => 'required|string|max:100',
            'seat_count' => 'required|integer|min:1',
        ]);

        $communitySeat = ZoneCommunitySeat::create($validated);

        return response()->json([
            'message' => 'Community seat created successfully',
            'data' => $communitySeat->load('zone'),
        ], 201);
    }

    public function updateCommunitySeat(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-geography');

        $communitySeat = ZoneCommunitySeat::findOrFail($id);

        $validated = $request->validate([
            'zone_id' => 'sometimes|uuid|exists:electoral_zone,zone_id',
            'community_name' => 'sometimes|string|max:100',
            'seat_count' => 'sometimes|integer|min:1',
        ]);

        $communitySeat->update($validated);

        return response()->json([
            'message' => 'Community seat updated successfully',
            'data' => $communitySeat->fresh('zone'),
        ]);
    }

    public function destroyCommunitySeat(string $id): JsonResponse
    {
        Gate::authorize('manage-geography');

        $communitySeat = ZoneCommunitySeat::findOrFail($id);
        $communitySeat->delete();

        return response()->json(['message' => 'Community seat deleted successfully']);
    }

    public function setCommunitySeats(Request $request, string $zoneId): JsonResponse
    {
        Gate::authorize('manage-geography');

        $zone = ElectoralZone::findOrFail($zoneId);

        $validated = $request->validate([
            'community_seats' => 'required|array|min:1',
            'community_seats.*.community_name' => 'required|string|max:100',
            'community_seats.*.seat_count' => 'required|integer|min:1',
        ]);

        // Verify total seats match zone total
        $totalSeats = collect($validated['community_seats'])->sum('seat_count');
        if ($totalSeats !== $zone->seats_total) {
            return response()->json([
                'message' => 'Total community seats must equal zone total seats',
                'zone_total' => $zone->seats_total,
                'provided_total' => $totalSeats,
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Delete existing community seats
            ZoneCommunitySeat::where('zone_id', $zoneId)->delete();

            // Create new community seats
            foreach ($validated['community_seats'] as $seat) {
                ZoneCommunitySeat::create([
                    'zone_id' => $zoneId,
                    'community_name' => $seat['community_name'],
                    'seat_count' => $seat['seat_count'],
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Community seats set successfully',
                'data' => $zone->fresh('communitySeats'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to set community seats',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
