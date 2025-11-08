<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CandidatePartySeeder extends Seeder
{
    /**
     * Seed the candidate_party junction table.
     * Maps candidates to their political party affiliations.
     */
    public function run(): void
    {
        // Get all candidates and parties
        $candidates = DB::table('candidate')->get();
        $parties = DB::table('party')->get();

        if ($candidates->count() === 0 || $parties->count() === 0) {
            $this->command->error('Candidates and Parties must be seeded first!');
            return;
        }

        // Map about 70% of candidates to parties (30% independents)
        foreach ($candidates as $candidate) {
            // 70% chance of party affiliation
            if (rand(1, 100) <= 70) {
                $party = $parties->random();
                
                DB::table('candidate_party')->insert([
                    'candidate_id' => $candidate->candidate_id,
                    'party_id' => $party->party_id,
                    'start_date' => sprintf('%d-%02d-%02d', rand(2015, 2022), rand(1, 12), rand(1, 28)),
                    'end_date' => null, // Still active member
                ]);
            }
        }

        $this->command->info('Candidate-Party associations seeded successfully!');
    }
}
