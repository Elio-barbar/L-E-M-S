<?php

namespace App\Http\Controllers\API\V1\Finance;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Candidate;
use App\Models\ListEntity;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Donation::with(['donor', 'candidate', 'list', 'election']);

        if ($request->has('candidate_id')) {
            $query->where('candidate_id', $request->candidate_id);
        }

        if ($request->has('list_id')) {
            $query->where('list_id', $request->list_id);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('from_date')) {
            $query->where('donation_date', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->where('donation_date', '<=', $request->to_date);
        }

        $donations = $query->orderBy('donation_date', 'desc')->get();
        
        $totalAmount = $donations->sum('amount');

        return response()->json([
            'data' => $donations,
            'total' => $donations->count(),
            'total_amount' => $totalAmount,
        ]);
    }

    public function show(string $id): JsonResponse
    {
        $donation = Donation::with(['donor', 'candidate', 'list', 'election'])->findOrFail($id);
        return response()->json($donation);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-donations');

        $validated = $request->validate([
            'election_id' => 'required|uuid|exists:election,election_id',
            'donor_id' => 'required|uuid|exists:donor,donor_id',
            'candidate_id' => 'nullable|uuid|exists:candidate,candidate_id',
            'list_id' => 'nullable|uuid|exists:list_entity,list_id',
            'type' => 'required|in:Cash,In-Kind',
            'amount' => 'required|numeric|min:0',
            'currency' => 'required|string|max:3',
            'donation_date' => 'required|date',
            'in_kind_description' => 'required_if:type,In-Kind|nullable|string',
            'receipt_number' => 'nullable|string|max:50',
            'compliance_verified' => 'boolean',
        ]);

        // Must donate to either candidate or list, not both
        if (isset($validated['candidate_id']) && isset($validated['list_id'])) {
            return response()->json([
                'message' => 'Donation must be to either candidate or list, not both',
            ], 422);
        }

        if (!isset($validated['candidate_id']) && !isset($validated['list_id'])) {
            return response()->json([
                'message' => 'Donation must specify either candidate_id or list_id',
            ], 422);
        }

        $donation = Donation::create($validated);

        return response()->json([
            'message' => 'Donation recorded successfully',
            'data' => $donation->load(['donor', 'candidate', 'list']),
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-donations');

        $donation = Donation::findOrFail($id);

        $validated = $request->validate([
            'type' => 'sometimes|in:Cash,In-Kind',
            'amount' => 'sometimes|numeric|min:0',
            'currency' => 'sometimes|string|max:3',
            'donation_date' => 'sometimes|date',
            'in_kind_description' => 'nullable|string',
            'receipt_number' => 'nullable|string|max:50',
            'compliance_verified' => 'boolean',
        ]);

        $donation->update($validated);

        return response()->json([
            'message' => 'Donation updated successfully',
            'data' => $donation,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Gate::authorize('manage-donations');

        $donation = Donation::findOrFail($id);
        $donation->delete();

        return response()->json(['message' => 'Donation deleted successfully']);
    }

    public function complianceReport(Request $request): JsonResponse
    {
        Gate::authorize('view-finance-reports');

        $query = Donation::with(['donor', 'candidate', 'list']);

        if ($request->has('election_id')) {
            $query->where('election_id', $request->election_id);
        }

        $donations = $query->get();

        $report = [
            'total_donations' => $donations->count(),
            'total_amount' => $donations->sum('amount'),
            'verified' => $donations->where('compliance_verified', true)->count(),
            'unverified' => $donations->where('compliance_verified', false)->count(),
            'by_type' => [
                'cash' => [
                    'count' => $donations->where('type', 'Cash')->count(),
                    'amount' => $donations->where('type', 'Cash')->sum('amount'),
                ],
                'in_kind' => [
                    'count' => $donations->where('type', 'In-Kind')->count(),
                    'amount' => $donations->where('type', 'In-Kind')->sum('amount'),
                ],
            ],
            'by_recipient_type' => [
                'candidates' => $donations->whereNotNull('candidate_id')->count(),
                'lists' => $donations->whereNotNull('list_id')->count(),
            ],
        ];

        return response()->json($report);
    }

    public function byCandidateOrList(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'candidate_id' => 'required_without:list_id|uuid|exists:candidate,candidate_id',
            'list_id' => 'required_without:candidate_id|uuid|exists:list_entity,list_id',
        ]);

        $query = Donation::with(['donor', 'election']);

        if (isset($validated['candidate_id'])) {
            $query->where('candidate_id', $validated['candidate_id']);
            $recipient = Candidate::findOrFail($validated['candidate_id']);
        } else {
            $query->where('list_id', $validated['list_id']);
            $recipient = ListEntity::findOrFail($validated['list_id']);
        }

        $donations = $query->orderBy('donation_date', 'desc')->get();

        return response()->json([
            'recipient' => $recipient,
            'donations' => $donations,
            'total_amount' => $donations->sum('amount'),
            'donation_count' => $donations->count(),
        ]);
    }
}
