<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResultSeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Aggregates count_record data into official election results.
     */
    public function run(): void
    {
        // Get all elections
        $elections = DB::table('election')->get();
        
        if ($elections->count() === 0) {
            $this->command->error('Elections must be seeded first!');
            return;
        }

        $resultCount = 0;

        foreach ($elections as $election) {
            // Get all electoral zones for this election
            $zones = DB::table('electoral_zone')
                ->where('election_id', $election->election_id)
                ->get();

            foreach ($zones as $zone) {
                // Get all approved lists for this election (not just zone)
                $lists = DB::table('list')
                    ->where('election_id', $election->election_id)
                    ->where('approved', true)
                    ->get();

                if ($lists->count() === 0) {
                    continue;
                }

                // Aggregate votes from count_records for this zone
                $countRecords = DB::table('count_record')
                    ->join('vote_batch', 'count_record.batch_id', '=', 'vote_batch.batch_id')
                    ->join('polling_station', 'vote_batch.station_id', '=', 'polling_station.station_id')
                    ->where('polling_station.zone_id', $zone->zone_id)
                    ->select('count_record.list_votes_json', 'count_record.candidate_pref_votes_json')
                    ->get();

                // Aggregate list votes
                $listVotes = [];
                $candidateVotes = [];
                
                foreach ($countRecords as $record) {
                    // Parse list votes JSON
                    if ($record->list_votes_json) {
                        $listData = json_decode($record->list_votes_json, true);
                        foreach ($listData as $listId => $votes) {
                            if (!isset($listVotes[$listId])) {
                                $listVotes[$listId] = 0;
                            }
                            $listVotes[$listId] += $votes;
                        }
                    }
                    
                    // Parse candidate preferential votes JSON
                    if ($record->candidate_pref_votes_json) {
                        $candData = json_decode($record->candidate_pref_votes_json, true);
                        foreach ($candData as $candId => $votes) {
                            if (!isset($candidateVotes[$candId])) {
                                $candidateVotes[$candId] = 0;
                            }
                            $candidateVotes[$candId] += $votes;
                        }
                    }
                }

                // Calculate total votes in zone
                $totalVotes = array_sum($listVotes);

                if ($totalVotes === 0) {
                    continue; // No votes cast in this zone
                }

                // Create results for each list
                $listResults = [];
                foreach ($lists as $list) {
                    $votes = $listVotes[$list->list_id] ?? 0;
                    $percentage = $totalVotes > 0 ? ($votes / $totalVotes) * 100 : 0;
                    
                    $listResults[] = [
                        'list_id' => $list->list_id,
                        'votes' => $votes,
                        'percentage' => $percentage,
                    ];
                }

                // Sort lists by votes (descending)
                usort($listResults, function($a, $b) {
                    return $b['votes'] <=> $a['votes'];
                });

                // Assign ranks and determine winners
                // For Lebanese elections: Use proportional representation
                // Simplified: Top 3 lists win seats proportionally
                $seatsInZone = min(5, count($listResults)); // Example: 5 seats per zone
                $rank = 1;
                
                foreach ($listResults as $index => $listResult) {
                    // Calculate seats won (simplified proportional allocation)
                    $seatsWon = 0;
                    if ($index < $seatsInZone && $listResult['percentage'] >= 10) {
                        // Lists with >10% get seats proportionally
                        $seatsWon = max(1, round(($listResult['percentage'] / 100) * $seatsInZone));
                    }

                    DB::table('results')->insert([
                        'id' => Str::uuid(),
                        'election_id' => $election->election_id,
                        'electoral_zone_id' => $zone->zone_id,
                        'candidate_id' => null,
                        'list_id' => $listResult['list_id'],
                        'total_votes' => $listResult['votes'],
                        'preferential_votes' => 0,
                        'vote_percentage' => round($listResult['percentage'], 2),
                        'seats_won' => $seatsWon,
                        'rank' => $rank++,
                        'is_winner' => $seatsWon > 0,
                        'is_published' => $election->election_id === DB::table('election')->where('code', 'PARL-2022')->value('election_id'), // Publish past election
                        'published_at' => $election->election_id === DB::table('election')->where('code', 'PARL-2022')->value('election_id') 
                            ? now()->subMonths(6) 
                            : null,
                        'notes' => $seatsWon > 0 ? 'Winner - Allocated seats based on proportional representation' : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    $resultCount++;
                }

                // Create results for individual candidates (preferential votes)
                foreach ($lists as $list) {
                    // Get candidates for this list
                    $candidates = DB::table('list_candidate')
                        ->join('candidate', 'list_candidate.candidate_id', '=', 'candidate.candidate_id')
                        ->where('list_candidate.list_id', $list->list_id)
                        ->select('candidate.candidate_id', 'candidate.full_name')
                        ->get();

                    foreach ($candidates as $candidate) {
                        $prefVotes = $candidateVotes[$candidate->candidate_id] ?? 0;
                        
                        if ($prefVotes > 0) {
                            DB::table('results')->insert([
                                'id' => Str::uuid(),
                                'election_id' => $election->election_id,
                                'electoral_zone_id' => $zone->zone_id,
                                'candidate_id' => $candidate->candidate_id,
                                'list_id' => $list->list_id,
                                'total_votes' => $listVotes[$list->list_id] ?? 0,
                                'preferential_votes' => $prefVotes,
                                'vote_percentage' => 0,
                                'seats_won' => 0,
                                'rank' => null,
                                'is_winner' => false,
                                'is_published' => $election->election_id === DB::table('election')->where('code', 'PARL-2022')->value('election_id'),
                                'published_at' => $election->election_id === DB::table('election')->where('code', 'PARL-2022')->value('election_id') 
                                    ? now()->subMonths(6) 
                                    : null,
                                'notes' => "Preferential votes: {$prefVotes}",
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                            
                            $resultCount++;
                        }
                    }
                }
            }
        }

        $this->command->info("Results aggregated successfully! Total: {$resultCount}");
    }
}
