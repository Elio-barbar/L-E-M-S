<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoteSeeder extends Seeder
{
    /**
     * Seed individual votes for each vote batch.
     * Simulates realistic voting patterns.
     */
    public function run(): void
    {
        $batches = DB::table('vote_batch')->get();
        
        if ($batches->count() === 0) {
            $this->command->error('Vote batches must be seeded first!');
            return;
        }

        $lists = DB::table('list')->where('approved', true)->get();
        $candidates = DB::table('candidate')->get();
        $districts = DB::table('district')->pluck('district_id')->toArray();
        $cities = DB::table('city')->pluck('city_id')->toArray();
        
        if ($lists->count() === 0) {
            $this->command->error('Lists must be seeded first!');
            return;
        }

        $voteCount = 0;
        $religions = ['Maronite', 'Sunni', 'Shia', 'Druze', 'Greek Orthodox', 'Greek Catholic', 'Armenian Orthodox', 'Other'];
        $methods = ['Paper', 'Electronic', 'Paper'];

        foreach ($batches as $batch) {
            // Generate 15-40 votes per batch (realistic turnout)
            $votesInBatch = rand(15, 40);
            
            for ($i = 0; $i < $votesInBatch; $i++) {
                $list = $lists->random();
                
                // 70% of voters also choose a preferential candidate
                $prefCandidate = null;
                $prefRank = null;
                
                if (rand(1, 100) <= 70) {
                    // Get candidates from the chosen list
                    $listCandidates = DB::table('list_candidate')
                        ->where('list_id', $list->list_id)
                        ->pluck('candidate_id')
                        ->toArray();
                    
                    if (count($listCandidates) > 0) {
                        $prefCandidate = $listCandidates[array_rand($listCandidates)];
                        $prefRank = rand(1, 3); // Rank preference 1-3
                    }
                }

                // 95% of votes are valid
                $isValid = rand(1, 100) <= 95;
                $invalidReason = null;
                
                if (!$isValid) {
                    $reasons = [
                        'Multiple lists marked',
                        'Ballot defaced',
                        'No clear choice',
                        'Invalid mark'
                    ];
                    $invalidReason = $reasons[array_rand($reasons)];
                }

                DB::table('vote')->insert([
                    'vote_id' => (string) Str::uuid(),
                    'batch_id' => $batch->batch_id,
                    'ballot_id' => $batch->ballot_id,
                    'list_id' => $isValid ? $list->list_id : null,
                    'preferential_candidate_id' => $isValid ? $prefCandidate : null,
                    'preference_rank' => $prefRank,
                    'recorded_ts' => $batch->opened_ts, // Vote recorded during batch time
                    'voter_age_at_vote' => rand(18, 85),
                    'voter_gender' => ['M', 'F'][rand(0, 1)],
                    'voter_religion' => $religions[array_rand($religions)],
                    'voter_district' => count($districts) > 0 ? $districts[array_rand($districts)] : null,
                    'voter_city' => count($cities) > 0 ? $cities[array_rand($cities)] : null,
                    'method' => $methods[array_rand($methods)],
                    'is_valid' => $isValid,
                    'invalid_reason' => $invalidReason,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $voteCount++;
            }
        }

        $this->command->info("✓ Created {$voteCount} individual votes across " . $batches->count() . " batches");
    }
}
