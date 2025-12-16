<?php

namespace App\Http\Controllers\API\V1\Party;

use App\Http\Controllers\Controller;
use App\Models\Voter;
use App\Models\VoterOpinion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PartyVoterController extends Controller
{
    /**
     * Get list of voters in the delegate's assigned district.
     * Supports filtering by family name, street, etc.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Voter::query();

        // Filter by name (search across all name fields)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name_en', 'like', "%{$search}%")
                  ->orWhere('last_name_en', 'like', "%{$search}%")
                  ->orWhere('first_name_ar', 'like', "%{$search}%")
                  ->orWhere('last_name_ar', 'like', "%{$search}%")
                  ->orWhere('national_id', 'like', "%{$search}%");
            });
        }

        // Filter by family name specifically (useful for "Family Tree" feature)
        if ($request->has('family_name')) {
            $family = $request->family_name;
            $query->where(function($q) use ($family) {
                $q->where('last_name_en', 'like', "%{$family}%")
                  ->orWhere('last_name_ar', 'like', "%{$family}%");
            });
        }
        
        // Filter by location
        if ($request->has('district_id')) {
            $query->where('domicile_district_id', $request->district_id);
        }

        // Eager load the latest opinion for this party
        // Note: VoterOpinion has a global PartyScope that filters by Auth::user()->party_id
        // So we just need to load the relationship.
        $query->with(['voterOpinions' => function($q) {
            $q->latest('survey_date');
        }]);

        $voters = $query->paginate(20);

        return response()->json($voters);
    }

    /**
     * Record a voter's sentiment.
     */
    public function storeOpinion(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'voter_id' => 'required|exists:voter,voter_id',
            'sentiment' => 'required|string', // e.g., 'Strong Support', 'Leaning', 'Undecided', 'Against'
            'notes' => 'nullable|string',
            'subject_type' => 'required|string', // 'Party', 'Candidate', 'List'
            'subject_id' => 'required|uuid',
            'election_id' => 'nullable|uuid|exists:election,election_id',
        ]);

        // Check if opinion already exists for this subject/voter/party context
        // The PartyScope will automatically ensure we only see/edit our party's records
        
        $opinion = VoterOpinion::updateOrCreate(
            [
                'voter_id' => $validated['voter_id'],
                'subject_type' => $validated['subject_type'],
                'subject_id' => $validated['subject_id'],
                // If election_id is provided, scope by it. Otherwise, assume current active election.
                // For simplicity, we'll use the provided one or null.
                'election_id' => $request->input('election_id')
            ],
            [
                'opinion_id' => (string) Str::uuid(), // Only used on create
                'sentiment' => $validated['sentiment'],
                'notes' => $validated['notes'],
                'recorded_by' => Auth::id(), // The delegate
                'survey_date' => now(),
            ]
        );

        return response()->json([
            'message' => 'Voter opinion recorded successfully',
            'data' => $opinion
        ]);
    }

    /**
     * Real-time aggregation of sentiments.
     */
    public function stats(Request $request): JsonResponse
    {
        // The PartyScope is automatically applied to VoterOpinion
        
        $query = VoterOpinion::query();

        if ($request->has('election_id')) {
            $query->where('election_id', $request->election_id);
        }

        if ($request->has('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $stats = $query->select('sentiment', DB::raw('count(*) as count'))
            ->groupBy('sentiment')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->sentiment => $item->count];
            });
            
        $total = $stats->sum();

        return response()->json([
            'breakdown' => $stats,
            'total_surveyed' => $total
        ]);
    }

    /**
     * Get demographic breakdown of party supporters.
     */
    public function demographics(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user->party_id) {
            return response()->json(['message' => 'User is not linked to any party'], 403);
        }

        // Get voters who support THIS party (Strong Support, Support, or Leaning)
        $supporters = VoterOpinion::whereIn('sentiment', ['Strong Support', 'Support', 'Leaning'])
            ->where('subject_type', 'Party')
            ->where('subject_id', $user->party_id)
            ->with('voter')
            ->get()
            ->pluck('voter')
            ->filter(); // Remove nulls

        // Calculate Age Distribution
        $ageDistribution = [
            '18-25' => 0,
            '26-35' => 0,
            '36-45' => 0,
            '46-55' => 0,
            '56-65' => 0,
            '65+' => 0
        ];

        foreach ($supporters as $voter) {
            if ($voter && $voter->dob) {
                $age = \Carbon\Carbon::parse($voter->dob)->age;
                if ($age >= 18 && $age <= 25) $ageDistribution['18-25']++;
                elseif ($age >= 26 && $age <= 35) $ageDistribution['26-35']++;
                elseif ($age >= 36 && $age <= 45) $ageDistribution['36-45']++;
                elseif ($age >= 46 && $age <= 55) $ageDistribution['46-55']++;
                elseif ($age >= 56 && $age <= 65) $ageDistribution['56-65']++;
                elseif ($age > 65) $ageDistribution['65+']++;
            }
        }

        // Calculate Gender Distribution
        $genderDistribution = [
            'Male' => 0,
            'Female' => 0
        ];

        foreach ($supporters as $voter) {
            if ($voter) {
                if ($voter->gender === 'M') $genderDistribution['Male']++;
                elseif ($voter->gender === 'F') $genderDistribution['Female']++;
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'age' => $ageDistribution,
                'gender' => $genderDistribution,
                'total_supporters' => $supporters->count()
            ]
        ]);
    }
}
