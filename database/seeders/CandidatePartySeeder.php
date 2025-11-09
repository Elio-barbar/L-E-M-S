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
        $allCandidates = DB::table('candidate')->get();
        $parties = DB::table('party')->get();

        if ($allCandidates->count() === 0 || $parties->count() === 0) {
            $this->command->error('Candidates and Parties must be seeded first!');
            return;
        }

        // Real candidate-party mappings based on your data
        $realMappings = [
            ['candidate_first' => 'Gebran', 'candidate_last' => 'Bassil', 'party_acronym' => 'FPM', 'start_date' => '2005-09-01'],
            ['candidate_first' => 'Ghassan', 'candidate_last' => 'Hasbani', 'party_acronym' => 'LF', 'start_date' => '2016-01-01'],
            ['candidate_first' => 'Nadim', 'candidate_last' => 'Gemayel', 'party_acronym' => 'Kataeb', 'start_date' => '2000-01-01'],
            ['candidate_first' => 'Nicolas', 'candidate_last' => 'Sehnaoui', 'party_acronym' => 'FPM', 'start_date' => '2005-09-01'],
        ];

        // Map real candidates to their parties
        foreach ($realMappings as $mapping) {
            $candidate = $allCandidates->first(function($c) use ($mapping) {
                return $c->first_name_en === $mapping['candidate_first'] && 
                       $c->last_name_en === $mapping['candidate_last'];
            });

            $party = $parties->first(function($p) use ($mapping) {
                return $p->acronym === $mapping['party_acronym'];
            });

            if ($candidate && $party) {
                DB::table('candidate_party')->insert([
                    'candidate_id' => $candidate->candidate_id,
                    'party_id' => $party->party_id,
                    'start_date' => $mapping['start_date'],
                    'end_date' => null, // Still active member
                ]);
            } else {
                if (!$candidate) {
                    $this->command->warn("Candidate {$mapping['candidate_first']} {$mapping['candidate_last']} not found!");
                }
                if (!$party) {
                    $this->command->warn("Party {$mapping['party_acronym']} not found!");
                }
            }
        }

        // Map remaining candidates to parties (about 60% of remaining candidates)
        $mappedCandidateIds = DB::table('candidate_party')->pluck('candidate_id')->toArray();
        
        foreach ($allCandidates as $candidate) {
            // Skip already mapped candidates
            if (in_array($candidate->candidate_id, $mappedCandidateIds)) {
                continue;
            }

            // 60% chance of party affiliation (40% independents)
            if (rand(1, 100) <= 60) {
                $party = $parties->random();
                
                DB::table('candidate_party')->insert([
                    'candidate_id' => $candidate->candidate_id,
                    'party_id' => $party->party_id,
                    'start_date' => sprintf('%d-%02d-%02d', rand(2010, 2022), rand(1, 12), rand(1, 28)),
                    'end_date' => null, // Still active member
                ]);
            }
        }

        $this->command->info('Candidate-Party associations seeded successfully with real mappings!');
    }
}
