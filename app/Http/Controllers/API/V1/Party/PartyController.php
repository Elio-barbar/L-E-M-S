<?php

namespace App\Http\Controllers\API\V1\Party;

use App\Http\Controllers\Controller;
use App\Models\Party;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PartyController extends Controller
{
    public function index(): JsonResponse
    {
        $parties = Party::with(['alliances', 'candidates.lists'])->get();
        
        // Format the response to include lists at party level
        $parties = $parties->map(function ($party) {
            $party->lists = $party->lists()->get();
            return $party;
        });
        
        return response()->json(['data' => $parties, 'total' => $parties->count()]);
    }

    public function show(string $id): JsonResponse
    {
        $party = Party::with(['alliances', 'candidates.lists'])->findOrFail($id);
        
        // Add lists to party
        $party->lists = $party->lists()->get();
        
        return response()->json($party);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-parties');

        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:party,code',
            'name_ar' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'ideology' => 'nullable|string|max:100',
            'founding_date' => 'nullable|date',
            'leader' => 'nullable|string|max:120',
            'contact_email' => 'nullable|email|max:120',
            'contact_phone' => 'nullable|string|max:20',
            'website_url' => 'nullable|url|max:255',
            'logo' => 'nullable|file|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = $request->file('logo')->store('party-logos', 'public');
        }

        $party = Party::create($validated);

        return response()->json([
            'message' => 'Party created successfully',
            'data' => $party,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-parties');

        $party = Party::findOrFail($id);

        $validated = $request->validate([
            'code' => 'sometimes|string|max:20|unique:party,code,' . $id . ',party_id',
            'name_ar' => 'sometimes|string|max:120',
            'name_en' => 'sometimes|string|max:120',
            'ideology' => 'nullable|string|max:100',
            'founding_date' => 'nullable|date',
            'leader' => 'nullable|string|max:120',
            'contact_email' => 'nullable|email|max:120',
            'contact_phone' => 'nullable|string|max:20',
            'website_url' => 'nullable|url|max:255',
            'logo' => 'nullable|file|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($party->logo_path) {
                Storage::disk('public')->delete($party->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('party-logos', 'public');
        }

        $party->update($validated);

        return response()->json([
            'message' => 'Party updated successfully',
            'data' => $party,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Gate::authorize('manage-parties');

        $party = Party::findOrFail($id);

        if ($party->logo_path) {
            Storage::disk('public')->delete($party->logo_path);
        }

        $party->delete();

        return response()->json(['message' => 'Party deleted successfully']);
    }
}
