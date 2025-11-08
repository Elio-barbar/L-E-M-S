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
                
                if (rand(1, 100) <= 70) {
                    // Get candidates from the chosen list
                    $listCandidates = DB::table('list_candidate')
                        ->where('list_id', $list->list_id)
                        ->pluck('candidate_id')
                        ->toArray();
                    
                    if (count($listCandidates) > 0) {
                        $prefCandidate = $listCandidates[array_rand($listCandidates)];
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

                // UPDATED: Only use fields that exist in migration (removed preference_rank, voter demographics, method)
                DB::table('vote')->insert([
                    'vote_id' => (string) Str::uuid(),
                    'batch_id' => $batch->batch_id,
                    'ballot_id' => $batch->ballot_id,
                    'voter_id' => null, // Could link to actual voters if needed
                    'list_id' => $isValid ? $list->list_id : null,
                    'preferential_candidate_id' => $isValid ? $prefCandidate : null,
                    'recorded_ts' => $batch->opened_ts, // Vote recorded during batch time
                    'is_valid' => $isValid,
                    'invalid_reason' => $invalidReason,
                ]);
                
                $voteCount++;
            }
        }

        $this->command->info("✓ Created {$voteCount} individual votes across " . $batches->count() . " batches");
    }
}
