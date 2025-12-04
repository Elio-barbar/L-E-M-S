<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class StatisticsController extends Controller
{
    public function index(): JsonResponse
    {
        try {
            // Get elections
            $elections = DB::table('election')
                ->select('election_id', 'title_en', 'title_ar', 'election_date', 'election_type')
                ->get();

            // Get electoral zones
            $zones = DB::table('electoral_zone')
                ->select('zone_id', 'name_en', 'name_ar', 'description')
                ->get();

            // Get results with zone info
            $results = DB::table('result')
                ->select(
                    'result_id',
                    'election_id',
                    'zone_id',
                    'candidate_id',
                    'list_id',
                    'total_list_votes_in_zone',
                    'total_preferential_votes',
                    'seats_won',
                    'is_elected'
                )
                ->get();

            // Get lists (parties)
            $lists = DB::table('list')
                ->select('list_id', 'name', 'list_no', 'slogan')
                ->get();

            // Get vote distribution by list (Using Results table for accuracy)
            $votesByList = DB::table('result')
                ->select('list_id', 'total_list_votes_in_zone as vote_count')
                ->whereNull('candidate_id')
                ->get();

            // Demographics: prefer using voters that are linked to votes (voted voters),
            // but fall back to the full `voter` table when vote->voter_id is not populated.
            $votedVoters = DB::table('vote')
                ->join('voter', 'vote.voter_id', '=', 'voter.voter_id')
                ->select('voter.gender', 'voter.religion_community', 'voter.dob')
                ->whereNotNull('vote.voter_id')
                ->get();

            $allVoters = DB::table('voter')
                ->select('gender', 'religion_community', 'dob')
                ->get();

            $useVoted = $votedVoters->count() > 0;
            $voterDemographics = $useVoted ? $votedVoters : $allVoters;

            // Process age distribution
            $ageDistribution = [
                '18-25' => 0,
                '26-35' => 0,
                '36-45' => 0,
                '46-55' => 0,
                '56-65' => 0,
                '65+' => 0
            ];

            foreach ($voterDemographics as $voter) {
                if ($voter->dob) {
                    $age = \Carbon\Carbon::parse($voter->dob)->age;
                    if ($age >= 18 && $age <= 25) $ageDistribution['18-25']++;
                    elseif ($age >= 26 && $age <= 35) $ageDistribution['26-35']++;
                    elseif ($age >= 36 && $age <= 45) $ageDistribution['36-45']++;
                    elseif ($age >= 46 && $age <= 55) $ageDistribution['46-55']++;
                    elseif ($age >= 56 && $age <= 65) $ageDistribution['56-65']++;
                    elseif ($age > 65) $ageDistribution['65+']++;
                }
            }

            // Process gender distribution
            $genderDistribution = [
                'Male' => 0,
                'Female' => 0,
                'Other' => 0
            ];

            foreach ($voterDemographics as $voter) {
                if ($voter->gender === 'M') {
                    $genderDistribution['Male']++;
                } elseif ($voter->gender === 'F') {
                    $genderDistribution['Female']++;
                } else {
                    $genderDistribution['Other']++;
                }
            }

            // Process religious distribution
            $religiousDistribution = [];
            foreach ($voterDemographics as $voter) {
                if ($voter->religion_community) {
                    if (!isset($religiousDistribution[$voter->religion_community])) {
                        $religiousDistribution[$voter->religion_community] = 0;
                    }
                    $religiousDistribution[$voter->religion_community]++;
                }
            }

            // Get party performance (from results)
            // Only use list-level results (candidate_id is null) to avoid double counting
            $partyPerformance = DB::table('result')
                ->join('list', 'result.list_id', '=', 'list.list_id')
                ->select(
                    'list.list_id',
                    'list.name',
                    'list.list_no',
                    DB::raw('SUM(result.total_list_votes_in_zone) as total_votes'),
                    DB::raw('SUM(result.seats_won) as seats_won')
                )
                ->whereNull('result.candidate_id')
                ->groupBy('list.list_id', 'list.name', 'list.list_no')
                ->orderByDesc('total_votes')
                ->get();

            // Get vote validity stats (Using Count Records as Vote table might be empty in simulation)
            $totalValidVotes = DB::table('count_list_total')->sum('vote_count');
            // In simulation, we assume 0 invalid votes for now unless recorded elsewhere
            $totalInvalidVotes = 0; 
            
            // Fallback to Vote table if Count Records are empty (legacy support)
            if ($totalValidVotes == 0) {
                $voteValidityRaw = DB::table('vote')
                    ->select(
                        DB::raw('SUM(CASE WHEN is_valid = 1 THEN 1 ELSE 0 END) as valid_votes'),
                        DB::raw('SUM(CASE WHEN is_valid = 0 THEN 1 ELSE 0 END) as invalid_votes'),
                        DB::raw('COUNT(*) as total_votes')
                    )
                    ->first();
                
                if ($voteValidityRaw && $voteValidityRaw->total_votes > 0) {
                    $voteValidity = $voteValidityRaw;
                    $totalValidVotes = $voteValidityRaw->valid_votes;
                } else {
                    $voteValidity = (object)[
                        'valid_votes' => 0,
                        'invalid_votes' => 0,
                        'total_votes' => 0
                    ];
                }
            } else {
                $voteValidity = (object)[
                    'valid_votes' => $totalValidVotes,
                    'invalid_votes' => $totalInvalidVotes,
                    'total_votes' => $totalValidVotes + $totalInvalidVotes
                ];
            }

            // Get preferential voting stats
            $totalPreferential = DB::table('count_candidate_total')->sum('vote_count');
            
            if ($totalPreferential == 0 && $totalValidVotes == 0) {
                 // Fallback to Vote table
                 $preferentialVoting = DB::table('vote')
                    ->select(
                        DB::raw('SUM(CASE WHEN preferential_candidate_id IS NOT NULL THEN 1 ELSE 0 END) as with_preference'),
                        DB::raw('SUM(CASE WHEN preferential_candidate_id IS NULL THEN 1 ELSE 0 END) as without_preference')
                    )
                    ->first();
            } else {
                $preferentialVoting = (object)[
                    'with_preference' => $totalPreferential,
                    'without_preference' => max(0, $totalValidVotes - $totalPreferential)
                ];
            }

            // Get audit status (if exists in adjudication table)
            $auditStatus = DB::table('adjudication')
                ->select('status', DB::raw('COUNT(*) as count'))
                ->groupBy('status')
                ->get();

            // Additional summary metrics
            $totalCandidates = DB::table('candidate')->count();
            $totalPollingCenters = DB::table('polling_center')->count();
            $totalVoters = DB::table('voter')->count();
            $votesWithVoterId = DB::table('vote')->whereNotNull('voter_id')->count();
            $totalVotes = $voteValidity->total_votes ?? 0;
            $turnoutPercent = $totalVoters > 0 ? round(($totalVotes / $totalVoters) * 100, 1) : 0;

            // Force use of all voters for demographics if no voted voters found (Simulation mode)
            if (!$useVoted && $totalVotes > 0) {
                // We have votes but no linked voters (simulation), so show demographics of the population
                // This is better than showing empty charts
                $voterDemographics = $allVoters;
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'elections' => $elections,
                    'zones' => $zones,
                    'results' => $results,
                    'lists' => $lists,
                    'votesByList' => $votesByList,
                    'demographics' => [
                        'age' => $ageDistribution,
                        'gender' => $genderDistribution,
                        'religious' => $religiousDistribution
                    ],
                    'partyPerformance' => $partyPerformance,
                    'voteValidity' => $voteValidity,
                    'preferentialVoting' => $preferentialVoting,
                    'auditStatus' => $auditStatus,
                    'summary' => [
                        'total_votes' => $totalVotes,
                        'total_zones' => $zones->count(),
                        'total_lists' => $lists->count(),
                        'total_candidates' => $totalCandidates,
                        'total_polling_centers' => $totalPollingCenters,
                        'total_voters' => $totalVoters,
                        'votes_with_voter_id' => $votesWithVoterId,
                        'turnout_percent' => $turnoutPercent,
                        'total_voters_with_demographics' => $voterDemographics->count(),
                        'demographics_from_votes' => $useVoted
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
