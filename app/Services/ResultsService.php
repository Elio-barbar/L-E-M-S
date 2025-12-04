<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\CountRecord;
use App\Models\Election;
use App\Models\ElectoralZone;
use App\Models\ListEntity;
use App\Models\Result;
use App\Models\ResultHistory;
use App\Models\ZoneCommunitySeat;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Results Service
 * 
 * Implements Lebanese Law 44/2017 - Proportional representation electoral system with preferential voting.
 * 
 * Lebanese Electoral System (Law 44/2017):
 * - Proportional representation based on lists
 * - Preferential votes for candidates within lists
 * - Seat allocation using largest remainder method (Hare quota)
 * - Electoral quotient = Total valid votes / Total seats
 * - Lists below electoral quotient are disqualified
 * - Confessional (sectarian) seat allocation per zone
 * - Winners determined by preferential votes respecting sectarian quotas
 */
class ResultsService
{
    /**
     * Calculate results for an election in a specific electoral zone
     * 
     * Implements the complete Lebanese Law 44/2017 calculation process:
     * 1. Calculate electoral quotient (threshold)
     * 2. Disqualify lists below quotient
     * 3. Distribute seats to qualified lists (largest remainder method)
     * 4. Rank candidates by preferential votes
     * 5. Assign winners respecting confessional seat quotas
     */
    public function calculateResults(string $electionId, string $electoralZoneId): Collection
    {
        $election = Election::findOrFail($electionId);
        $zone = ElectoralZone::with('communitySeats')->findOrFail($electoralZoneId);

        // Get verified count record IDs for this election and zone
        $countRecordIds = $this->getVerifiedCountRecordIds($electionId, $electoralZoneId);

        if ($countRecordIds->isEmpty()) {
            throw new \Exception('No verified count records found for this election and zone.');
        }

        // Step 1: Aggregate list votes from count_list_total
        $listVotes = $this->aggregateListVotes($countRecordIds);

        // Step 2: Calculate total valid votes
        $totalValidVotes = $listVotes->sum('total_votes');

        if ($totalValidVotes == 0) {
            throw new \Exception('No valid votes found for this zone.');
        }

        // Step 3: Get total seats available for this zone
        $totalSeats = $zone->seats_total ?? 10;

        // Step 4: Calculate electoral quotient (threshold) - Lebanese Law 44/2017
        $electoralQuotient = $totalValidVotes / $totalSeats;

        // Step 5: Disqualify lists below electoral quotient
        $qualifiedLists = $listVotes->filter(function ($list) use ($electoralQuotient) {
            return $list['total_votes'] >= $electoralQuotient;
        });

        if ($qualifiedLists->isEmpty()) {
            throw new \Exception('No lists qualified (all lists below electoral quotient threshold).');
        }

        // Step 6: Allocate seats to qualified lists using largest remainder method
        $seatAllocation = $this->allocateSeatsLargestRemainder(
            $qualifiedLists,
            $electoralQuotient,
            $totalSeats
        );

        // Step 7: Aggregate preferential votes for candidates
        $candidateVotes = $this->aggregateCandidateVotes($countRecordIds);

        // Step 8: Get confessional seat requirements
        $communitySeatRequirements = $this->getCommunitySeatRequirements($zone);

        // Step 9: Determine winning candidates respecting confessional quotas
        $candidateResults = $this->determineWinners(
            $seatAllocation,
            $candidateVotes,
            $communitySeatRequirements,
            $totalValidVotes
        );

        // Step 10: Store results in database
        $this->storeResults($election, $zone, $seatAllocation, $candidateResults);

        return collect([
            'election_id' => $electionId,
            'electoral_zone_id' => $electoralZoneId,
            'total_valid_votes' => $totalValidVotes,
            'electoral_quotient' => round($electoralQuotient, 2),
            'total_seats' => $totalSeats,
            'qualified_lists' => $qualifiedLists->count(),
            'disqualified_lists' => $listVotes->count() - $qualifiedLists->count(),
            'list_results' => $seatAllocation,
            'candidate_results' => $candidateResults,
            'community_seat_distribution' => $communitySeatRequirements,
        ]);
    }

    /**
     * Get verified count record IDs for the given election and zone
     */
    protected function getVerifiedCountRecordIds(string $electionId, string $electoralZoneId): Collection
    {
        return DB::table('count_record')
            ->join('vote_batch', 'count_record.batch_id', '=', 'vote_batch.batch_id')
            ->join('polling_station', 'vote_batch.station_id', '=', 'polling_station.station_id')
            ->join('polling_center', 'polling_station.center_id', '=', 'polling_center.center_id')
            ->join('district', 'polling_center.district_id', '=', 'district.district_id')
            ->join('zone_district', 'district.district_id', '=', 'zone_district.district_id')
            ->where('zone_district.zone_id', $electoralZoneId)
            ->where('count_record.status', 'verified')
            ->select('count_record.count_id')
            ->pluck('count_id');
    }

    /**
     * Aggregate list votes from count_list_total table
     */
    protected function aggregateListVotes(Collection $countRecordIds): Collection
    {
        $listTotals = DB::table('count_list_total')
            ->whereIn('count_id', $countRecordIds)
            ->select('list_id', DB::raw('SUM(vote_count) as total_votes'))
            ->groupBy('list_id')
            ->get();

        return $listTotals->map(function ($row) {
            $list = ListEntity::find($row->list_id);
            return [
                'list_id' => $row->list_id,
                'list_name' => $list?->name ?? 'Unknown List',
                'total_votes' => (int) $row->total_votes,
            ];
        });
    }

    /**
     * Aggregate candidate preferential votes from count_candidate_total table
     */
    protected function aggregateCandidateVotes(Collection $countRecordIds): Collection
    {
        $candidateTotals = DB::table('count_candidate_total')
            ->whereIn('count_id', $countRecordIds)
            ->select('candidate_id', DB::raw('SUM(vote_count) as preferential_votes'))
            ->groupBy('candidate_id')
            ->get();

        return $candidateTotals->map(function ($row) {
            $candidate = Candidate::with('lists')->find($row->candidate_id);
            return [
                'candidate_id' => $row->candidate_id,
                'candidate_name' => $candidate?->full_name_en ?? 'Unknown Candidate',
                'religion_community' => $candidate?->religion_community ?? null,
                'list_id' => $candidate?->lists->first()?->list_id ?? null,
                'preferential_votes' => (int) $row->preferential_votes,
            ];
        });
    }

    /**
     * Get confessional seat requirements for the zone
     */
    protected function getCommunitySeatRequirements(ElectoralZone $zone): Collection
    {
        return $zone->communitySeats->map(function ($communitySeat) {
            return [
                'community_name' => $communitySeat->community_name,
                'seat_count' => $communitySeat->seat_count,
                'seats_filled' => 0, // Will be updated as we assign winners
            ];
        });
    }

    /**
     * Allocate seats using Lebanese largest remainder method (Hare quota)
     * 
     * Lebanese Law 44/2017:
     * Step 1: Divide each list's votes by electoral quotient
     * Step 2: Assign floor(result) seats to each list
     * Step 3: Distribute remaining seats by largest remainder (decimal part)
     */
    protected function allocateSeatsLargestRemainder(
        Collection $qualifiedLists,
        float $electoralQuotient,
        int $totalSeats
    ): Collection {
        $seatsAllocated = 0;
        
        // First allocation: Full quotas
        $results = $qualifiedLists->map(function ($list) use ($electoralQuotient, &$seatsAllocated) {
            $quota = $list['total_votes'] / $electoralQuotient;
            $fullQuotas = floor($quota);
            $remainder = $quota - $fullQuotas;
            
            $seatsAllocated += $fullQuotas;
            
            return array_merge($list, [
                'quota' => round($quota, 4),
                'full_quotas' => $fullQuotas,
                'remainder' => round($remainder, 4),
                'seats_won' => $fullQuotas,
                'vote_percentage' => 0, // Will calculate later
            ]);
        });

        // Second allocation: Distribute remaining seats by largest remainder
        $remainingSeats = $totalSeats - $seatsAllocated;
        
        if ($remainingSeats > 0) {
            $sortedByRemainder = $results->sortByDesc('remainder')->values();
            
            $sortedByRemainder = $sortedByRemainder->map(function ($item, $key) use ($remainingSeats) {
                if ($key < $remainingSeats) {
                    $item['seats_won']++;
                }
                return $item;
            });
            
            // Re-sort by list_id to maintain order
            $results = $sortedByRemainder->sortBy('list_id')->values();
        }

        // Calculate vote percentages
        $totalVotes = $qualifiedLists->sum('total_votes');
        $results = $results->map(function ($list) use ($totalVotes) {
            $list['vote_percentage'] = round(($list['total_votes'] / $totalVotes) * 100, 2);
            return $list;
        });

        return $results;
    }

    /**
     * Determine winning candidates respecting confessional seat quotas
     * 
     * Lebanese Law 44/2017 - Step 4:
     * - Rank candidates within each list by preferential votes
     * - Assign seats to highest-ranking candidates
     * - Respect confessional (sectarian) seat allocation per zone
     * - A candidate can only win if their sect has available seats
     */
    protected function determineWinners(
        Collection $seatAllocation,
        Collection $candidateVotes,
        Collection $communitySeatRequirements,
        int $totalValidVotes
    ): Collection {
        // Get lists that won seats
        $winningLists = $seatAllocation->where('seats_won', '>', 0);

        // Track seats filled per community
        $communitySeatsTracker = $communitySeatRequirements->keyBy('community_name')->map(function ($req) {
            return [
                'required' => $req['seat_count'],
                'filled' => 0,
            ];
        })->all();

        $candidateResults = collect();

        foreach ($winningLists as $list) {
            // Get candidates from this list, sorted by preferential votes (descending)
            $listCandidates = $candidateVotes
                ->where('list_id', $list['list_id'])
                ->sortByDesc('preferential_votes')
                ->values();

            $seatsToFill = $list['seats_won'];
            $seatsFilled = 0;

            // Assign seats to candidates respecting confessional quotas
            foreach ($listCandidates as $index => $candidate) {
                if ($seatsFilled >= $seatsToFill) {
                    // List has filled all its seats
                    break;
                }

                $community = $candidate['religion_community'];
                
                // Check if this community has available seats
                if (!isset($communitySeatsTracker[$community])) {
                    // Community not in zone requirements, candidate cannot win
                    $isWinner = false;
                    $seatsWon = 0;
                } elseif ($communitySeatsTracker[$community]['filled'] >= $communitySeatsTracker[$community]['required']) {
                    // Community seats already filled, candidate cannot win
                    $isWinner = false;
                    $seatsWon = 0;
                } else {
                    // Assign seat to this candidate
                    $isWinner = true;
                    $seatsWon = 1;
                    $seatsFilled++;
                    $communitySeatsTracker[$community]['filled']++;
                }

                $candidateResults->push([
                    'candidate_id' => $candidate['candidate_id'],
                    'candidate_name' => $candidate['candidate_name'],
                    'religion_community' => $community,
                    'list_id' => $list['list_id'],
                    'list_name' => $list['list_name'],
                    'preferential_votes' => $candidate['preferential_votes'],
                    'total_list_votes' => $list['total_votes'],
                    'vote_percentage' => round(($candidate['preferential_votes'] / $totalValidVotes) * 100, 2),
                    'rank_in_list' => $index + 1,
                    'is_winner' => $isWinner,
                    'seats_won' => $seatsWon,
                ]);
            }
        }

        return $candidateResults->sortByDesc('preferential_votes')->values();
    }

    /**
     * Store calculated results in database
     */
    protected function storeResults(
        Election $election,
        ElectoralZone $zone,
        Collection $seatAllocation,
        Collection $candidateResults
    ): void {
        DB::transaction(function () use ($election, $zone, $seatAllocation, $candidateResults) {
            // Store list results (aggregate per list)
            foreach ($seatAllocation as $listResult) {
                $result = Result::updateOrCreate(
                    [
                        'election_id' => $election->election_id,
                        'zone_id' => $zone->zone_id,
                        'list_id' => $listResult['list_id'],
                        'candidate_id' => null,
                    ],
                    [
                        'total_list_votes_in_zone' => $listResult['total_votes'],
                        'total_preferential_votes' => 0, // Not applicable for list-level results
                        'rank_in_list' => null,
                        'seats_won' => $listResult['seats_won'],
                        'is_winner' => $listResult['seats_won'] > 0,
                        'status' => 'Preliminary',
                    ]
                );

                // Log history if updating
                if ($result->wasChanged()) {
                    ResultHistory::create([
                        'result_id' => $result->result_id,
                        'modified_by' => Auth::id(),
                        'old_values' => $result->getOriginal(),
                        'new_values' => $result->getAttributes(),
                        'reason' => 'Results calculation - List totals',
                    ]);
                }
            }

            // Store candidate results
            foreach ($candidateResults as $candidateResult) {
                $result = Result::updateOrCreate(
                    [
                        'election_id' => $election->election_id,
                        'zone_id' => $zone->zone_id,
                        'candidate_id' => $candidateResult['candidate_id'],
                        'list_id' => $candidateResult['list_id'],
                    ],
                    [
                        'total_list_votes_in_zone' => $candidateResult['total_list_votes'],
                        'total_preferential_votes' => $candidateResult['preferential_votes'],
                        'rank_in_list' => $candidateResult['rank_in_list'],
                        'seats_won' => $candidateResult['seats_won'],
                        'is_winner' => $candidateResult['is_winner'],
                        'status' => 'Preliminary',
                    ]
                );

                if ($result->wasChanged()) {
                    ResultHistory::create([
                        'result_id' => $result->result_id,
                        'modified_by' => Auth::id(),
                        'old_values' => $result->getOriginal(),
                        'new_values' => $result->getAttributes(),
                        'reason' => 'Results calculation - Candidate results',
                    ]);
                }
            }
        });
    }

    /**
     * Get results summary for an election
     */
    public function getElectionSummary(string $electionId): array
    {
        $results = Result::where('election_id', $electionId)
            ->where('status', '!=', 'Preliminary') // Only include published/official results
            ->with(['candidate', 'list', 'zone'])
            ->get();

        // Only count candidate winners to avoid double counting with list totals
        $winners = $results->where('is_winner', true)->whereNotNull('candidate_id');
        
        // For total votes, we should use list totals (candidate_id is null)
        $listResults = $results->whereNull('candidate_id');

        return [
            'total_seats' => $winners->sum('seats_won'),
            'total_votes' => $listResults->sum('total_list_votes_in_zone'),
            'electoral_zones' => $results->groupBy('zone_id')->count(),
            'winning_candidates' => $winners->count(),
            'winning_lists' => $winners->unique('list_id')->count(),
        ];
    }

    /**
     * Publish results (make them public)
     */
    public function publishResults(string $electionId, ?string $electoralZoneId = null): int
    {
        $query = Result::where('election_id', $electionId);

        if ($electoralZoneId) {
            $query->where('zone_id', $electoralZoneId);
        }

        return $query->update([
            'status' => 'Official',
            'published_at' => now(),
        ]);
    }

    /**
     * Get results aggregated by party
     */
    public function getResultsByParty(string $electionId): Collection
    {
        $results = Result::where('election_id', $electionId)
            ->where('status', '!=', 'Preliminary')
            ->with(['candidate.parties', 'zone'])
            ->get();

        $partyStats = collect();

        foreach ($results as $result) {
            // Skip list-level results to avoid double counting and misattribution
            if (!$result->candidate_id) {
                continue;
            }

            // Determine party (use first party or 'Independent')
            $party = $result->candidate?->parties->first();
            $partyName = $party ? $party->name : 'Independent';
            $partyId = $party ? $party->party_id : 'independent';
            // Assuming party might have color in future, or use a hash of name for consistency
            $partyColor = '#808080'; 

            if (!$partyStats->has($partyId)) {
                $partyStats->put($partyId, [
                    'party_id' => $partyId,
                    'party_name' => $partyName,
                    'seats_won' => 0,
                    'total_preferential_votes' => 0,
                    'winning_candidates' => []
                ]);
            }

            $stats = $partyStats->get($partyId);
            $stats['total_preferential_votes'] += $result->total_preferential_votes;

            if ($result->is_winner) {
                $stats['seats_won'] += $result->seats_won;
                $stats['winning_candidates'][] = [
                    'candidate_id' => $result->candidate_id,
                    'name' => $result->candidate?->full_name_en,
                    'zone' => $result->zone?->name_en,
                    'votes' => $result->total_preferential_votes
                ];
            }

            $partyStats->put($partyId, $stats);
        }

        return $partyStats->values()->sortByDesc('seats_won');
    }
}
