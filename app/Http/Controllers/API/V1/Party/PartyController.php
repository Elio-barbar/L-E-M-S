<?php

namespace App\Http\Controllers\API\V1\Party;

use App\Http\Controllers\Controller;
use App\Models\Party;
use App\Http\Resources\PartyResource;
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
        // Note: The custom accessor 'lists' in Party model is not a true relationship, 
        // so we can't eager load it directly with 'with()'. 
        // However, we can access it and the Resource will handle it.
        
        return response()->json([
            'data' => PartyResource::collection($parties),
            'total' => $parties->count()
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $party = Party::with(['alliances', 'candidates.lists'])->findOrFail($id);
        
        return response()->json(new PartyResource($party));
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-parties');

        $validated = $request->validate([
            'code' => 'nullable|string|max:20',
            'acronym' => 'nullable|string|max:20|unique:party,acronym',
            'name_ar' => 'nullable|string|max:120',
            'name_en' => 'nullable|string|max:120',
            'name' => 'nullable|string|max:120',
            'ideology' => 'nullable|string|max:100',
            'founding_date' => 'nullable|date',
            'founded_on' => 'nullable|date',
            'leader' => 'nullable|string|max:120',
            'contact_email' => 'nullable|email|max:120',
            'contact_phone' => 'nullable|string|max:20',
            'website_url' => 'nullable|url|max:255',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|file|image|max:2048',
            'logo_url' => 'nullable|url|max:2048',
        ]);

        // Map frontend fields to database columns
        $data = [
            'party_id' => \Illuminate\Support\Str::uuid(),
            'name' => $validated['name'] ?? $validated['name_en'] ?? 'Unknown Party',
            'acronym' => $validated['acronym'] ?? $validated['code'] ?? null,
            'founded_on' => $validated['founded_on'] ?? $validated['founding_date'] ?? null,
            'leader' => $validated['leader'] ?? null,
            'ideology' => $validated['ideology'] ?? null,
            'website' => $validated['website'] ?? $validated['website_url'] ?? null,
            // 'hq_address' => ... // Not in request
        ];

        if ($request->hasFile('logo')) {
            $data['logo_url'] = $request->file('logo')->store('party-logos', 'public');
        } elseif (isset($validated['logo_url'])) {
            $data['logo_url'] = $validated['logo_url'];
        }

        $party = Party::create($data);

        return response()->json([
            'message' => 'Party created successfully',
            'data' => new PartyResource($party),
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-parties');

        $party = Party::findOrFail($id);

        $validated = $request->validate([
            'code' => 'nullable|string|max:20',
            'acronym' => 'nullable|string|max:20|unique:party,acronym,' . $id . ',party_id',
            'name_ar' => 'nullable|string|max:120',
            'name_en' => 'nullable|string|max:120',
            'name' => 'nullable|string|max:120',
            'ideology' => 'nullable|string|max:100',
            'founding_date' => 'nullable|date',
            'founded_on' => 'nullable|date',
            'leader' => 'nullable|string|max:120',
            'contact_email' => 'nullable|email|max:120',
            'contact_phone' => 'nullable|string|max:20',
            'website_url' => 'nullable|url|max:255',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|file|image|max:2048',
            'logo_url' => 'nullable|url|max:2048',
        ]);

        $data = [];
        if (isset($validated['name'])) $data['name'] = $validated['name'];
        elseif (isset($validated['name_en'])) $data['name'] = $validated['name_en'];

        if (isset($validated['acronym'])) $data['acronym'] = $validated['acronym'];
        elseif (isset($validated['code'])) $data['acronym'] = $validated['code'];

        if (isset($validated['founded_on'])) $data['founded_on'] = $validated['founded_on'];
        elseif (isset($validated['founding_date'])) $data['founded_on'] = $validated['founding_date'];

        if (isset($validated['leader'])) $data['leader'] = $validated['leader'];
        if (isset($validated['ideology'])) $data['ideology'] = $validated['ideology'];
        
        if (isset($validated['website'])) $data['website'] = $validated['website'];
        elseif (isset($validated['website_url'])) $data['website'] = $validated['website_url'];

        if ($request->hasFile('logo')) {
            // Delete old logo if exists and is a local file
            if ($party->logo_url && !filter_var($party->logo_url, FILTER_VALIDATE_URL)) {
                Storage::disk('public')->delete($party->logo_url);
            }
            $data['logo_url'] = $request->file('logo')->store('party-logos', 'public');
        } elseif (isset($validated['logo_url'])) {
            $data['logo_url'] = $validated['logo_url'];
        }

        $party->update($data);

        return response()->json([
            'message' => 'Party updated successfully',
            'data' => new PartyResource($party),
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
