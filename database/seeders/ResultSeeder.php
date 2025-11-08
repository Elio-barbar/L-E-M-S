<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResultSeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Creates sample election results based on existing data
     */
    public function run(): void
    {
        // Get required data
        $elections = DB::table('election')->limit(2)->get();
        $zones = DB::table('electoral_zone')->limit(3)->get();
        $lists = DB::table('list')->limit(5)->get();
        $candidates = DB::table('candidate')->limit(20)->get();
        
        if ($elections->isEmpty() || $zones->isEmpty() || $lists->isEmpty() || $candidates->isEmpty()) {
            $this->command->warn('Missing required data. Please seed elections, zones, lists, and candidates first.');
            return;
        }

        $results = [];
        $resultCount = 0;
        $usedCombinations = [];

        foreach ($elections as $election) {
            foreach ($zones as $zone) {
                // Get a subset of lists for this zone
                $zoneLists = $lists->take(3);
                
                foreach ($zoneLists as $listIndex => $list) {
                    // Get a unique candidate for this election
                    $availableCandidates = $candidates->filter(function($candidate) use ($election, $usedCombinations) {
                        $key = $election->election_id . '-' . $candidate->candidate_id;
                        return !isset($usedCombinations[$key]);
                    });
                    
                    if ($availableCandidates->isEmpty()) {
                        continue;
                    }
                    
                    $candidate = $availableCandidates->random();
                    $key = $election->election_id . '-' . $candidate->candidate_id;
                    $usedCombinations[$key] = true;
                    
                    // Create result for each list in each zone
                    $totalVotes = rand(5000, 50000);
                    $seatsWon = $listIndex === 0 ? rand(1, 3) : rand(0, 2); // First list gets more seats
                    
                    $results[] = [
                        'result_id' => (string) Str::uuid(),
                        'election_id' => $election->election_id,
                        'zone_id' => $zone->zone_id,
                        'candidate_id' => $candidate->candidate_id,
                        'list_id' => $list->list_id,
                        'total_list_votes_in_zone' => $totalVotes,
                        'total_preferential_votes' => rand(1000, 10000),
                        'rank_in_list' => $listIndex + 1,
                        'seats_won' => $seatsWon,
                        'is_winner' => $seatsWon > 0,
                        'status' => ['Preliminary', 'Official', 'Contested'][array_rand(['Preliminary', 'Official', 'Contested'])],
                        'published_at' => $seatsWon > 0 ? now()->subDays(rand(1, 30)) : null,
                    ];
                    
                    $resultCount++;
                    
                    // Limit results
                    if ($resultCount >= 15) {
                        break 3;
                    }
                }
            }
        }

        DB::table('result')->insert($results);
        
        $this->command->info("Created {$resultCount} results successfully.");
    }
}
