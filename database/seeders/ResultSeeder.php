<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResultSeeder extends Seeder
{
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PE-2022')->orWhere('code', 'PE2022')->first();
        $zones = DB::table('electoral_zone')->get();
        
        if (!$election || $zones->isEmpty()) {
            $this->command->error('Election and Zones must be seeded first.');
            return;
        }

        $resultCount = 0;

        foreach ($zones as $zone) {
            // Get lists in this zone
            $lists = DB::table('list')
                ->where('zone_id', $zone->zone_id)
                ->where('election_id', $election->election_id)
                ->get();

            if ($lists->isEmpty()) {
                continue;
            }

            // Calculate total votes for this zone (random turnout)
            // Assume ~100,000 voters per zone, 40-60% turnout
            $totalZoneVotes = rand(40000, 60000);
            
            // Distribute votes among lists (random shares)
            $listShares = [];
            $totalShare = 0;
            foreach ($lists as $list) {
                $share = rand(10, 100);
                $listShares[$list->list_id] = $share;
                $totalShare += $share;
            }

            // Assign seats (simplified)
            $seatsAvailable = $zone->seats_total ?? 5; // Default if null
            $seatsDistributed = 0;

            foreach ($lists as $list) {
                // Calculate actual votes for this list
                $listVotes = (int) round(($listShares[$list->list_id] / $totalShare) * $totalZoneVotes);
                
                // Determine seats won (randomly for now, but proportional-ish)
                // In real life, this is complex. Here we just give seats to top lists.
                $seatsWon = 0;
                if ($listVotes > ($totalZoneVotes / count($lists))) {
                    $seatsWon = rand(0, min(3, $seatsAvailable - $seatsDistributed));
                }
                $seatsDistributed += $seatsWon;

                // 1. Create List Result (candidate_id = null)
                DB::table('result')->insert([
                    'result_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'zone_id' => $zone->zone_id,
                    'candidate_id' => null,
                    'list_id' => $list->list_id,
                    'total_list_votes_in_zone' => $listVotes,
                    'total_preferential_votes' => 0, // Not applicable for list entry
                    'rank_in_list' => null,
                    'seats_won' => $seatsWon,
                    'is_winner' => $seatsWon > 0,
                    'status' => 'Official',
                    'published_at' => now()->subDays(rand(1, 5)),
                ]);
                $resultCount++;

                // 2. Create Candidate Results
                $candidates = DB::table('list_candidate')
                    ->join('candidate', 'list_candidate.candidate_id', '=', 'candidate.candidate_id')
                    ->where('list_candidate.list_id', $list->list_id)
                    ->select('candidate.*', 'list_candidate.order_on_list')
                    ->get();

                // Distribute preferential votes among candidates
                // Usually sum of pref votes <= list votes
                $remainingPrefVotes = (int) ($listVotes * 0.9); // 90% of list voters cast a pref vote

                foreach ($candidates as $candidate) {
                    $prefVotes = rand(0, $remainingPrefVotes);
                    $remainingPrefVotes -= $prefVotes;
                    if ($remainingPrefVotes < 0) $remainingPrefVotes = 0;

                    // Determine if this candidate won one of the list's seats
                    // Simplified: Top candidates in the list get the seats
                    $isWinner = $seatsWon > 0; 
                    if ($isWinner) {
                        $seatsWon--; // Consume a seat
                    }

                    DB::table('result')->insert([
                        'result_id' => (string) Str::uuid(),
                        'election_id' => $election->election_id,
                        'zone_id' => $zone->zone_id,
                        'candidate_id' => $candidate->candidate_id,
                        'list_id' => $list->list_id,
                        'total_list_votes_in_zone' => $listVotes, // Same as list
                        'total_preferential_votes' => $prefVotes,
                        'rank_in_list' => $candidate->order_on_list,
                        'seats_won' => $isWinner ? 1 : 0, // Individual seat
                        'is_winner' => $isWinner,
                        'status' => 'Official',
                        'published_at' => now()->subDays(rand(1, 5)),
                    ]);
                    $resultCount++;
                }
            }
        }

        $this->command->info("Created {$resultCount} results successfully.");
    }
}
