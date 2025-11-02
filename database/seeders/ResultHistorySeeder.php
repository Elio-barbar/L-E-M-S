<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResultHistorySeeder extends Seeder
{
    /**
     * Seed result history - tracks changes to election results.
     */
    public function run(): void
    {
        $results = DB::table('results')->get();
        
        if ($results->count() === 0) {
            $this->command->warn('No results found. Run ResultSeeder first.');
            return;
        }

        $adminUser = DB::table('users')->where('email', 'admin@lems.test')->first();
        $userId = $adminUser ? $adminUser->id : null;

        $historyCount = 0;

        // Create history entries for ~20% of results (those that were corrected/adjusted)
        $resultsToModify = $results->random(min(10, $results->count()));

        foreach ($resultsToModify as $result) {
            // Simulate a correction scenario
            $oldVotes = $result->total_votes;
            $newVotes = $oldVotes + rand(-5, 10); // Small adjustment
            
            $oldPercentage = $result->vote_percentage;
            $newPercentage = round($oldPercentage + rand(-2, 2), 2);

            $reasons = [
                'Recount verification - discrepancy found and corrected',
                'Manual count adjustment after ballot review',
                'Data entry error correction',
                'Vote batch recount resulted in updated totals',
                'Electronic system sync correction',
            ];

            DB::table('result_history')->insert([
                'id' => (string) Str::uuid(),
                'result_id' => $result->id,
                'modified_by' => $userId,
                'old_values' => json_encode([
                    'total_votes' => $oldVotes,
                    'vote_percentage' => $oldPercentage,
                    'rank' => $result->rank,
                ]),
                'new_values' => json_encode([
                    'total_votes' => $newVotes,
                    'vote_percentage' => $newPercentage,
                    'rank' => $result->rank,
                ]),
                'reason' => $reasons[array_rand($reasons)],
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ]);

            $historyCount++;
        }

        $this->command->info("✓ Created {$historyCount} result history entries (corrections/adjustments)");
    }
}
