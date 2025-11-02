<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CountRecordSeeder extends Seeder
{
    public function run(): void
    {
        // Get vote batches
        $batches = DB::table('vote_batch')->get();
        
        if ($batches->count() === 0) {
            $this->command->error('Vote batches must be seeded first!');
            return;
        }

        // Get lists for vote distribution
        $lists = DB::table('list')->where('approved', true)->get();
        
        if ($lists->count() === 0) {
            $this->command->error('Electoral lists must be seeded first!');
            return;
        }

        // Create one count record per vote batch
        foreach ($batches as $batch) {
            // Generate random vote counts for each list
            $listVotes = [];
            $totalVotes = rand(50, 200); // Random votes per batch
            $invalidCount = rand(2, 10);
            $validVotes = $totalVotes - $invalidCount;
            
            // Distribute votes among lists
            $remainingVotes = $validVotes;
            foreach ($lists as $index => $list) {
                if ($index === $lists->count() - 1) {
                    // Last list gets remaining votes
                    $listVotes[$list->list_id] = $remainingVotes;
                } else {
                    $votes = rand(5, min(50, $remainingVotes - ($lists->count() - $index - 1) * 5));
                    $listVotes[$list->list_id] = $votes;
                    $remainingVotes -= $votes;
                }
            }

            // Generate candidate preferential votes (within their lists)
            $candidatePrefs = [];
            foreach ($lists as $list) {
                $listCandidates = DB::table('list_candidate')
                    ->where('list_id', $list->list_id)
                    ->get();
                
                $listVoteCount = $listVotes[$list->list_id] ?? 0;
                $prefsDistributed = 0;
                
                foreach ($listCandidates as $lc) {
                    // 60% of list votes have preferential votes
                    $prefVotes = rand(0, (int)($listVoteCount * 0.6 / $listCandidates->count()));
                    $candidatePrefs[$lc->candidate_id] = $prefVotes;
                    $prefsDistributed += $prefVotes;
                }
            }

            DB::table('count_record')->insert([
                'count_id' => (string) Str::uuid(),
                'batch_id' => $batch->batch_id,
                'list_votes_json' => json_encode($listVotes),
                'candidate_pref_votes_json' => json_encode($candidatePrefs),
                'invalid_count' => $invalidCount,
                'remarks' => 'Standard counting procedure followed. No irregularities observed.',
                'signed_protocol_url' => 'https://lems-storage.lb/protocols/' . $batch->batch_id . '.pdf',
            ]);
        }

        $this->command->info('Count records seeded successfully!');
    }
}
