<?php

namespace App\Http\Controllers\API\V1\Finance;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\Donation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DonorController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Donor::with('donations');

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('organization_name', 'like', "%{$search}%");
            });
        }

        $donors = $query->get();
        return response()->json(['data' => $donors, 'total' => $donors->count()]);
    }

    public function show(string $id): JsonResponse
    {
        $donor = Donor::with(['donations.candidate', 'donations.list'])->findOrFail($id);
        
        $totalDonated = $donor->donations->sum('amount');
        
        return response()->json([
            'data' => $donor,
            'total_donated' => $totalDonated,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-donors');

        $validated = $request->validate([
            'type' => 'required|in:Individual,Organization,Anonymous',
            'full_name' => 'required_if:type,Individual|nullable|string|max:120',
            'organization_name' => 'required_if:type,Organization|nullable|string|max:255',
            'email' => 'nullable|email|max:120',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'id_number' => 'nullable|string|max:50',
        ]);

        $donor = Donor::create($validated);

        return response()->json([
            'message' => 'Donor created successfully',
            'data' => $donor,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-donors');

        $donor = Donor::findOrFail($id);

        $validated = $request->validate([
            'type' => 'sometimes|in:Individual,Organization,Anonymous',
            'full_name' => 'nullable|string|max:120',
            'organization_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:120',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'id_number' => 'nullable|string|max:50',
        ]);

        $donor->update($validated);

        return response()->json([
            'message' => 'Donor updated successfully',
            'data' => $donor,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Gate::authorize('manage-donors');

        $donor = Donor::findOrFail($id);
        $donor->delete();

        return response()->json(['message' => 'Donor deleted successfully']);
    }

    public function donationHistory(string $id): JsonResponse
    {
        $donor = Donor::findOrFail($id);
        
        $donations = Donation::where('donor_id', $id)
            ->with(['candidate', 'list', 'election'])
            ->orderBy('donation_date', 'desc')
            ->get();

        $stats = [
            'total_donated' => $donations->sum('amount'),
            'donation_count' => $donations->count(),
            'by_type' => [
                'cash' => $donations->where('type', 'Cash')->sum('amount'),
                'in_kind' => $donations->where('type', 'In-Kind')->sum('amount'),
            ],
        ];

        return response()->json([
            'data' => $donations,
            'statistics' => $stats,
        ]);
    }
}
