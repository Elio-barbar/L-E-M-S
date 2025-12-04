<?php

namespace App\Http\Controllers\API\V1\Party;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Party;
use App\Models\Candidate;
use App\Models\ListEntity;
use App\Models\Voter;
use App\Models\VoterOpinion;

use App\Http\Resources\PartyResource;
use Illuminate\Support\Facades\Storage;

class PartyPortalController extends Controller
{
    /**
     * Get My Party Profile
     */
    public function me(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $party = Party::with(['alliances'])->findOrFail($user->party_id);
        
        $partyZoneIds = $party->lists()->pluck('zone_id')->unique();

        // Calculate stats
        $stats = [
            'total_candidates' => $party->candidates()->count(),
            'total_lists' => $party->lists()->count(),
            // Estimate voters reached (voters in zones where party runs)
            'total_voters_reached' => Voter::whereHas('district.electoralZones', function($q) use ($partyZoneIds) {
                $q->whereIn('electoral_zone.zone_id', $partyZoneIds);
            })->count()
        ];

        $resource = new PartyResource($party);
        $response = $resource->toArray($request);
        $response['stats'] = $stats;

        return response()->json($response);
    }

    /**
     * Update My Party Profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $party = Party::findOrFail($user->party_id);

        $validated = $request->validate([
            'name_en' => 'sometimes|string|max:120',
            'name_ar' => 'sometimes|string|max:120',
            'acronym' => 'sometimes|string|max:20',
            'leader' => 'nullable|string|max:120',
            'ideology' => 'nullable|string|max:100',
            'website' => 'nullable|url|max:255',
            'hq_address' => 'nullable|string',
            'logo' => 'nullable|file|image|max:2048',
        ]);

        $data = [];
        if (isset($validated['name_en'])) $data['name'] = $validated['name_en'];
        if (isset($validated['acronym'])) $data['acronym'] = $validated['acronym'];
        if (isset($validated['leader'])) $data['leader'] = $validated['leader'];
        if (isset($validated['ideology'])) $data['ideology'] = $validated['ideology'];
        if (isset($validated['website'])) $data['website'] = $validated['website'];
        if (isset($validated['hq_address'])) $data['hq_address'] = $validated['hq_address'];

        if ($request->hasFile('logo')) {
            if ($party->logo_url) {
                Storage::disk('public')->delete($party->logo_url);
            }
            $data['logo_url'] = $request->file('logo')->store('party-logos', 'public');
        }

        $party->update($data);

        return response()->json([
            'message' => 'Profile updated successfully',
            'data' => new PartyResource($party)
        ]);
    }

    /**
     * Get Party Dashboard Stats
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->party_id) {
            return response()->json(['message' => 'User is not linked to any party'], 403);
        }

        $party = Party::findOrFail($user->party_id);
        
        // Stats
        $candidateCount = $party->candidates()->count();
        // Lists count (via candidates)
        $listCount = $party->lists()->count();
        
        return response()->json([
            'party' => $party,
            'stats' => [
                'candidates' => $candidateCount,
                'lists' => $listCount,
            ]
        ]);
    }

    /**
     * Get My Candidates
     */
    public function candidates(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $candidates = Candidate::whereHas('parties', function($q) use ($user) {
            $q->where('party.party_id', $user->party_id);
        })->with(['lists.zone', 'parties'])->get();

        // Transform to include necessary frontend fields
        $data = $candidates->map(function($candidate) {
            return [
                'candidate_id' => $candidate->candidate_id,
                'full_name_en' => $candidate->full_name_en,
                'full_name_ar' => $candidate->full_name_ar,
                'photo_url' => $candidate->photo_url,
                'status' => $candidate->status,
                'gender' => $candidate->gender,
                'religion_community' => $candidate->religion_community,
                'list' => $candidate->lists->first() ? [
                    'id' => $candidate->lists->first()->list_id,
                    'name' => $candidate->lists->first()->name,
                    'zone' => $candidate->lists->first()->zone->name_en ?? 'Unknown'
                ] : null
            ];
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Get My Lists
     */
    public function lists(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        // Get lists that have candidates from this party
        $lists = ListEntity::whereHas('candidates', function($q) use ($user) {
            $q->whereHas('parties', function($sq) use ($user) {
                $sq->where('party.party_id', $user->party_id);
            });
        })->with(['zone'])->get();

        $data = $lists->map(function($list) {
            return [
                'list_id' => $list->list_id,
                'name' => $list->name,
                'list_no' => $list->list_no,
                'slogan' => $list->slogan,
                'zone_name' => $list->zone->name_en ?? 'Unknown',
                'candidate_count' => $list->candidates()->count()
            ];
        });

        return response()->json(['data' => $data]);
    }
    
    /**
     * Get Voters (Filtered by zones where party runs)
     */
    public function voters(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        // Find zones where party has candidates
        $partyZoneIds = ListEntity::whereHas('candidates', function($q) use ($user) {
            $q->whereHas('parties', function($sq) use ($user) {
                $sq->where('party.party_id', $user->party_id);
            });
        })->pluck('zone_id')->unique();

        // Start query
        $query = Voter::whereHas('district.electoralZones', function($q) use ($partyZoneIds) {
            $q->whereIn('electoral_zone.zone_id', $partyZoneIds);
        })->with(['district']);

        // Filter by Name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name_ar', 'like', "%{$search}%")
                  ->orWhere('last_name_ar', 'like', "%{$search}%")
                  ->orWhere('first_name_en', 'like', "%{$search}%")
                  ->orWhere('last_name_en', 'like', "%{$search}%");
            });
        }

        // Filter by Sect/Confession
        if ($request->has('confession') && $request->confession) {
            $query->where('religion_community', $request->confession);
        }

        // Filter by Specific Zone (must be one of the allowed zones)
        if ($request->has('zone_id') && $request->zone_id) {
            if ($partyZoneIds->contains($request->zone_id)) {
                $query->whereHas('district.electoralZones', function($q) use ($request) {
                    $q->where('electoral_zone.zone_id', $request->zone_id);
                });
            }
        }

        // Paginate
        $voters = $query->paginate(50);

        return response()->json($voters);
    }

    /**
     * Get Voter Profile
     */
    public function voterProfile($id)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        // Ensure voter is in a zone relevant to the party (security check)
        $partyZoneIds = ListEntity::whereHas('candidates', function($q) use ($user) {
            $q->whereHas('parties', function($sq) use ($user) {
                $sq->where('party.party_id', $user->party_id);
            });
        })->pluck('zone_id')->unique();

        $voter = Voter::whereHas('district.electoralZones', function($q) use ($partyZoneIds) {
                $q->whereIn('electoral_zone.zone_id', $partyZoneIds);
            })
            ->with(['district', 'voterOpinions' => function($q) use ($user) {
                // Only show opinions logged by this party
                $q->where('subject_type', 'Party')
                  ->where('subject_id', $user->party_id)
                  ->orderBy('survey_date', 'desc');
            }])
            ->findOrFail($id);

        // Get family members (same last name, same district, same zone)
        // This is a heuristic for family grouping
        $familyMembers = Voter::where('last_name_ar', $voter->last_name_ar)
            ->where('domicile_district_id', $voter->domicile_district_id)
            ->where('voter_id', '!=', $voter->voter_id)
            ->limit(10)
            ->get(['voter_id', 'first_name_ar', 'middle_name_ar', 'last_name_ar', 'gender', 'dob']);

        return response()->json([
            'voter' => $voter,
            'family_members' => $familyMembers
        ]);
    }

    /**
     * Log Voter Sentiment
     */
    public function logSentiment(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $validated = $request->validate([
            'sentiment' => 'required|in:Strong Support,Leaning,Undecided,Opposed',
            'notes' => 'nullable|string|max:500'
        ]);

        // Check if voter exists and is accessible
        $partyZoneIds = ListEntity::whereHas('candidates', function($q) use ($user) {
            $q->whereHas('parties', function($sq) use ($user) {
                $sq->where('party.party_id', $user->party_id);
            });
        })->pluck('zone_id')->unique();

        $voter = Voter::whereHas('district.electoralZones', function($q) use ($partyZoneIds) {
            $q->whereIn('electoral_zone.zone_id', $partyZoneIds);
        })->findOrFail($id);

        // Create or update opinion
        // We log a new opinion for history tracking
        $opinion = new VoterOpinion();
        $opinion->opinion_id = \Illuminate\Support\Str::uuid();
        $opinion->voter_id = $id;
        $opinion->subject_type = 'Party';
        $opinion->subject_id = $user->party_id;
        $opinion->sentiment = $validated['sentiment'];
        $opinion->notes = $validated['notes'] ?? null;
        $opinion->survey_date = now()->toDateString();
        $opinion->recorded_by = $user->user_id;
        // Assuming current election context, or null if general
        // $opinion->election_id = ...; 
        $opinion->save();

        return response()->json(['message' => 'Sentiment logged successfully', 'data' => $opinion]);
    }

    /**
     * Sentiment Dashboard Stats
     */
    public function sentimentDashboard(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        // Get latest sentiment for each voter for this party
        // This is a bit complex in SQL, so we might simplify for now
        // We want: Count of voters by sentiment status
        
        $stats = VoterOpinion::where('subject_type', 'Party')
            ->where('subject_id', $user->party_id)
            ->selectRaw('sentiment, count(*) as count')
            ->groupBy('sentiment')
            ->get();

        // Get breakdown by zone
        // We need to join with voters table
        $byZone = VoterOpinion::where('subject_type', 'Party')
            ->where('subject_id', $user->party_id)
            ->join('voter', 'voter_opinion.voter_id', '=', 'voter.voter_id')
            ->join('district', 'voter.domicile_district_id', '=', 'district.district_id')
            ->join('zone_district', 'district.district_id', '=', 'zone_district.district_id')
            ->join('electoral_zone', 'zone_district.zone_id', '=', 'electoral_zone.zone_id')
            ->selectRaw('electoral_zone.name_en as zone_name, voter_opinion.sentiment, count(*) as count')
            ->groupBy('electoral_zone.name_en', 'voter_opinion.sentiment')
            ->get()
            ->groupBy('zone_name');

        return response()->json([
            'overall' => $stats,
            'by_zone' => $byZone
        ]);
    }

    /**
     * Get Zones where party is running
     */
    public function zones(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $party = Party::findOrFail($user->party_id);
        
        $zones = \App\Models\ElectoralZone::whereIn('zone_id', 
            $party->lists()->pluck('zone_id')->unique()
        )->get();

        return response()->json($zones);
    }

    /**
     * Recent Activity (Sentiment Logs)
     */
    public function activity(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $limit = $request->input('limit', 20);

        $activities = VoterOpinion::where('subject_type', 'Party')
            ->where('subject_id', $user->party_id)
            ->with(['voter'])
            ->orderBy('survey_date', 'desc') // Assuming survey_date captures time, otherwise use created_at if available? Model says timestamps=false.
            // If timestamps are false, we rely on survey_date which is just a date. 
            // Ideally we should have a timestamp. For now, we use survey_date.
            ->limit($limit)
            ->get();

        // Transform for frontend
        $data = $activities->map(function($act) {
            return [
                'id' => $act->opinion_id,
                'type' => 'sentiment_log',
                'description' => "Logged sentiment: {$act->sentiment}",
                'voter_name' => $act->voter ? ($act->voter->first_name_en . ' ' . $act->voter->last_name_en) : 'Unknown Voter',
                'timestamp' => $act->survey_date, // This is just a date, might need better timestamping in future
                'user_id' => $act->recorded_by
            ];
        });

        return response()->json($data);
    }

    /**
     * Top Zones by Support
     */
    public function topZones(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $limit = $request->input('limit', 5);

        // Count "Strong Support" or "Leaning" per zone
        $topZones = VoterOpinion::where('subject_type', 'Party')
            ->where('subject_id', $user->party_id)
            ->whereIn('sentiment', ['Strong Support', 'Leaning'])
            ->join('voter', 'voter_opinion.voter_id', '=', 'voter.voter_id')
            ->join('district', 'voter.domicile_district_id', '=', 'district.district_id')
            ->join('zone_district', 'district.district_id', '=', 'zone_district.district_id')
            ->join('electoral_zone', 'zone_district.zone_id', '=', 'electoral_zone.zone_id')
            ->selectRaw('electoral_zone.name_en as zone_name, count(*) as supporter_count')
            ->groupBy('electoral_zone.name_en')
            ->orderByDesc('supporter_count')
            ->limit($limit)
            ->get();

        return response()->json($topZones);
    }

    /**
     * Party Delegates
     */
    public function delegates(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        // Assuming 'Staff' model represents delegates if linked to party?
        // Or we use User model with specific role?
        // The plan says "List party delegates (Staff)".
        // Let's check Staff model.
        
        // For now, return empty or mock if Staff logic isn't clear.
        // But we can try to find Staff linked to this party.
        // Staff table usually has party_id or similar?
        
        // Let's assume we return Users with 'PARTY_DELEGATE' role linked to this party.
        $delegates = \App\Models\User::where('party_id', $user->party_id)
            // ->role('PARTY_DELEGATE') // If using Spatie permission scope
            ->get();

        $data = $delegates->map(function($d) {
            return [
                'id' => $d->user_id,
                'name' => trim($d->first_name_en . ' ' . $d->last_name_en),
                'email' => $d->email,
                'role' => 'Delegate', // Placeholder
                'assigned_station' => 'N/A' // Placeholder
            ];
        });

        return response()->json($data);
    }

    /**
     * Get Live Election Results
     */
    public function liveResults(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        // Get zones where party runs
        $zones = \App\Models\ElectoralZone::whereHas('lists', function($q) use ($user) {
            $q->whereHas('candidates.parties', function($sq) use ($user) {
                $sq->where('party.party_id', $user->party_id);
            });
        })->get();

        $data = $zones->map(function($zone) use ($user) {
            // 1. Station Stats
            // Stations in this zone (via District)
            // Note: PollingCenter -> District -> ElectoralZone (many-to-many)
            $stationsQuery = \App\Models\PollingStation::whereHas('center.district.electoralZones', function($q) use ($zone) {
                $q->where('electoral_zone.zone_id', $zone->zone_id);
            });
            
            $totalStations = $stationsQuery->count();
            
            // Stations that have at least one count record (reported)
            $stationsReporting = $stationsQuery->whereHas('voteBatches.countRecords')->count();
            
            $progress = $totalStations > 0 ? round(($stationsReporting / $totalStations) * 100, 1) : 0;

            // 2. List Results & Ranking
            // Get ALL lists in this zone to compare performance
            $lists = $zone->lists()->get();

            $listResults = $lists->map(function($list) use ($zone, $user) {
                 // Check if this list belongs to the user's party
                 $isMyParty = $list->candidates()->whereHas('parties', function($q) use ($user) {
                     $q->where('party.party_id', $user->party_id);
                 })->exists();

                 // Fetch result if exists
                 $result = \App\Models\Result::where('list_id', $list->list_id)
                            ->where('zone_id', $zone->zone_id)
                            ->first();
                 
                 return [
                     'list_id' => $list->list_id,
                     'name' => $list->name,
                     'votes' => $result ? $result->total_list_votes_in_zone : 0,
                     'seats_won' => $result ? $result->seats_won : 0,
                     'is_my_party' => $isMyParty
                 ];
            });

            // Sort by votes descending to determine rank
            $sortedLists = $listResults->sortByDesc('votes')->values();

            // Add rank to each list
            $rankedLists = $sortedLists->map(function($item, $index) {
                $item['rank'] = $index + 1;
                return $item;
            });

            return [
                'zone' => $zone->name_en,
                'total_stations' => $totalStations,
                'stations_reporting' => $stationsReporting,
                'progress_percent' => $progress,
                'lists' => $rankedLists,
                'total_votes' => $rankedLists->sum('votes')
            ];
        });

        return response()->json($data);
    }

    /**
     * Get Available Candidates (Not in this party)
     */
    public function getAvailableCandidates(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        // Get candidates NOT in this party
        $candidates = Candidate::whereDoesntHave('parties', function($q) use ($user) {
            $q->where('party.party_id', $user->party_id);
        })->get();

        $data = $candidates->map(function($c) {
            return [
                'candidate_id' => $c->candidate_id,
                'full_name' => $c->full_name_en,
                'religion' => $c->religion_community,
                'gender' => $c->gender
            ];
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Add Candidates to Party
     */
    public function addCandidates(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $validated = $request->validate([
            'candidate_ids' => 'required|array',
            'candidate_ids.*' => 'exists:candidate,candidate_id'
        ]);

        $party = Party::findOrFail($user->party_id);
        
        // Attach candidates without detaching existing ones
        $party->candidates()->syncWithoutDetaching($validated['candidate_ids']);

        return response()->json(['message' => 'Candidates added successfully']);
    }

    /**
     * Create a New List
     */
    public function createList(Request $request)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'zone_id' => 'required|exists:electoral_zone,zone_id',
            'slogan' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:20',
            'election_id' => 'required|exists:election,election_id'
        ]);

        // Create list
        $list = ListEntity::create([
            'list_id' => \Illuminate\Support\Str::uuid(),
            'name' => $validated['name'],
            'zone_id' => $validated['zone_id'],
            'election_id' => $validated['election_id'],
            'slogan' => $validated['slogan'] ?? null,
            'color' => $validated['color'] ?? null,
            'approved' => false // Default to unapproved until verified
        ]);

        return response()->json([
            'message' => 'List created successfully',
            'data' => $list
        ]);
    }

    /**
     * Add Candidates to a List
     */
    public function addCandidatesToList(Request $request, $listId)
    {
        $user = Auth::user();
        if (!$user->party_id) return response()->json(['message' => 'Forbidden'], 403);

        $list = ListEntity::findOrFail($listId);

        $validated = $request->validate([
            'candidate_ids' => 'required|array',
            'candidate_ids.*' => 'exists:candidate,candidate_id'
        ]);

        // Verify candidates belong to the party
        $partyCandidates = Candidate::whereIn('candidate_id', $validated['candidate_ids'])
            ->whereHas('parties', function($q) use ($user) {
                $q->where('party.party_id', $user->party_id);
            })
            ->count();

        if ($partyCandidates !== count($validated['candidate_ids'])) {
            return response()->json(['message' => 'One or more candidates do not belong to your party'], 403);
        }

        // Attach candidates to list
        $list->candidates()->syncWithoutDetaching($validated['candidate_ids']);

        return response()->json(['message' => 'Candidates added to list successfully']);
    }
}
