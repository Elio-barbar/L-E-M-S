<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\CountRecord;
use App\Models\Election;
use App\Models\ElectoralZone;
use App\Models\ListEntity;
use App\Models\Result;
use App\Models\ResultHistory;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Results Service
 * 
 * Implements Lebanese proportional representation electoral system with preferential voting.
 * 
 * Lebanese Electoral System:
 * - Proportional representation based on lists
 * - Preferential votes for candidates within lists
 * - Seat allocation using largest remainder method (Hare quota)
 * - Electoral quotient = Total valid votes / Total seats
 */
class ResultsService
{
    /**
     * Calculate results for an election in a specific electoral zone
     */
    public function calculateResults(string $electionId, string $electoralZoneId): Collection
    {
        $election = Election::findOrFail($electionId);
        $zone = ElectoralZone::findOrFail($electoralZoneId);

        // Get all count records for this election and zone
        $countRecords = CountRecord::where('election_id', $electionId)
            ->whereHas('pollingStation', function ($query) use ($electoralZoneId) {
                $query->where('electoral_zone_id', $electoralZoneId);
            })
            ->where('is_verified', true)
            ->get();

        if ($countRecords->isEmpty()) {
            throw new \Exception('No verified count records found for this election and zone.');
        }

        // Step 1: Calculate total votes per list
        $listVotes = $this->calculateListVotes($countRecords);

        // Step 2: Calculate total valid votes
        $totalValidVotes = $listVotes->sum('total_votes');

        // Step 3: Get total seats available for this zone
        $totalSeats = $zone->seats_count ?? 10; // Default to 10 if not set

        // Step 4: Calculate electoral quotient (Hare quota)
        $electoralQuotient = $totalValidVotes / $totalSeats;

        // Step 5: Allocate seats to lists using largest remainder method
        $seatAllocation = $this->allocateSeats($listVotes, $electoralQuotient, $totalSeats);

        // Step 6: Calculate preferential votes for candidates within winning lists
        $candidateResults = $this->calculateCandidateResults(
            $countRecords,
            $seatAllocation,
            $totalValidVotes
        );

        // Step 7: Store results in database
        $this->storeResults($election, $zone, $seatAllocation, $candidateResults);

        return collect([
            'election_id' => $electionId,
            'electoral_zone_id' => $electoralZoneId,
            'total_valid_votes' => $totalValidVotes,
            'electoral_quotient' => round($electoralQuotient, 2),
            'total_seats' => $totalSeats,
            'list_results' => $seatAllocation,
            'candidate_results' => $candidateResults,
        ]);
    }

    /**
     * Calculate total votes for each list
     */
    protected function calculateListVotes(Collection $countRecords): Collection
    {
        return $countRecords
            ->where('count_type', 'list')
            ->groupBy('list_id')
            ->map(function ($records, $listId) {
                $list = ListEntity::find($listId);
                return [
                    'list_id' => $listId,
                    'list_name' => $list?->name ?? 'Unknown List',
                    'total_votes' => $records->sum('vote_count'),
                ];
            })
            ->values();
    }

    /**
     * Allocate seats using Lebanese largest remainder method (Hare quota)
     */
    protected function allocateSeats(Collection $listVotes, float $electoralQuotient, int $totalSeats): Collection
    {
        $seatsAllocated = 0;
        
        // First allocation: Full quotas
        $results = $listVotes->map(function ($list) use ($electoralQuotient, &$seatsAllocated) {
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
            
            for ($i = 0; $i < $remainingSeats && $i < $sortedByRemainder->count(); $i++) {
                $sortedByRemainder[$i]['seats_won']++;
            }
            
            // Re-sort by list_id to maintain order
            $results = $sortedByRemainder->sortBy('list_id')->values();
        }

        // Calculate vote percentages
        $totalVotes = $listVotes->sum('total_votes');
        $results = $results->map(function ($list) use ($totalVotes) {
            $list['vote_percentage'] = round(($list['total_votes'] / $totalVotes) * 100, 2);
            return $list;
        });

        return $results;
    }

    /**
     * Calculate results for individual candidates based on preferential votes
     */
    protected function calculateCandidateResults(
        Collection $countRecords,
        Collection $seatAllocation,
        int $totalValidVotes
    ): Collection {
        // Get lists that won seats
        $winningLists = $seatAllocation->where('seats_won', '>', 0);

        $candidateResults = collect();

        foreach ($winningLists as $list) {
            // Get all preferential votes for candidates in this list
            $candidateVotes = $countRecords
                ->where('count_type', 'preferential')
                ->where('list_id', $list['list_id'])
                ->groupBy('candidate_id')
                ->map(function ($records, $candidateId) use ($totalValidVotes, $list) {
                    $candidate = Candidate::find($candidateId);
                    $preferentialVotes = $records->sum('vote_count');
                    
                    return [
                        'candidate_id' => $candidateId,
                        'candidate_name' => $candidate?->full_name ?? 'Unknown Candidate',
                        'list_id' => $list['list_id'],
                        'list_name' => $list['list_name'],
                        'preferential_votes' => $preferentialVotes,
                        'total_votes' => $list['total_votes'], // List votes
                        'vote_percentage' => round(($preferentialVotes / $totalValidVotes) * 100, 2),
                    ];
                })
                ->sortByDesc('preferential_votes')
                ->values();

            // Top N candidates win seats (where N = seats won by this list)
            $seatsForList = $list['seats_won'];
            
            $candidateVotes = $candidateVotes->map(function ($candidate, $index) use ($seatsForList) {
                $candidate['rank'] = $index + 1;
                $candidate['is_winner'] = $index < $seatsForList;
                $candidate['seats_won'] = $index < $seatsForList ? 1 : 0;
                return $candidate;
            });

            $candidateResults = $candidateResults->merge($candidateVotes);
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
            // Store list results
            foreach ($seatAllocation as $listResult) {
                $result = Result::updateOrCreate(
                    [
                        'election_id' => $election->id,
                        'electoral_zone_id' => $zone->id,
                        'list_id' => $listResult['list_id'],
                        'candidate_id' => null,
                    ],
                    [
                        'total_votes' => $listResult['total_votes'],
                        'vote_percentage' => $listResult['vote_percentage'],
                        'seats_won' => $listResult['seats_won'],
                        'is_winner' => $listResult['seats_won'] > 0,
                    ]
                );

                // Log history if updating
                if ($result->wasChanged()) {
                    ResultHistory::create([
                        'result_id' => $result->id,
                        'modified_by' => Auth::id(),
                        'old_values' => $result->getOriginal(),
                        'new_values' => $result->getAttributes(),
                        'reason' => 'Results calculation',
                    ]);
                }
            }

            // Store candidate results
            foreach ($candidateResults as $candidateResult) {
                $result = Result::updateOrCreate(
                    [
                        'election_id' => $election->id,
                        'electoral_zone_id' => $zone->id,
                        'candidate_id' => $candidateResult['candidate_id'],
                        'list_id' => $candidateResult['list_id'],
                    ],
                    [
                        'total_votes' => $candidateResult['total_votes'],
                        'preferential_votes' => $candidateResult['preferential_votes'],
                        'vote_percentage' => $candidateResult['vote_percentage'],
                        'seats_won' => $candidateResult['seats_won'],
                        'rank' => $candidateResult['rank'],
                        'is_winner' => $candidateResult['is_winner'],
                    ]
                );

                if ($result->wasChanged()) {
                    ResultHistory::create([
                        'result_id' => $result->id,
                        'modified_by' => Auth::id(),
                        'old_values' => $result->getOriginal(),
                        'new_values' => $result->getAttributes(),
                        'reason' => 'Results calculation',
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
            ->where('is_published', true)
            ->with(['candidate', 'list', 'electoralZone'])
            ->get();

        $winners = $results->where('is_winner', true);

        return [
            'total_seats' => $winners->sum('seats_won'),
            'total_votes' => $results->sum('total_votes'),
            'electoral_zones' => $results->groupBy('electoral_zone_id')->count(),
            'winning_candidates' => $winners->where('candidate_id', '!=', null)->count(),
            'winning_lists' => $winners->where('list_id', '!=', null)->unique('list_id')->count(),
        ];
    }

    /**
     * Publish results (make them public)
     */
    public function publishResults(string $electionId, ?string $electoralZoneId = null): int
    {
        $query = Result::where('election_id', $electionId);

        if ($electoralZoneId) {
            $query->where('electoral_zone_id', $electoralZoneId);
        }

        return $query->update([
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}
