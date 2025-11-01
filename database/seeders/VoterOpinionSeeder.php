<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoterOpinionSeeder extends Seeder
{
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        $voters = DB::table('voter')->limit(30)->get();
        $candidates = DB::table('candidate')->where('status', 'Approved')->limit(15)->get();
        $lists = DB::table('list')->where('approved', true)->limit(5)->get();
        $parties = DB::table('party')->limit(5)->get();
        $users = DB::table('users')->where('role', 'party_member')->limit(5)->get();

        if (!$election || $voters->count() === 0) {
            $this->command->error('Election and Voters must be seeded first!');
            return;
        }

        $sentiments = ['With', 'Against', 'Neutral', 'Unknown'];

        foreach ($voters as $voter) {
            // Each voter has opinions on 2-4 subjects
            $numOpinions = rand(2, 4);
            
            for ($i = 0; $i < $numOpinions; $i++) {
                // Randomly choose subject type
                $subjectType = ['Candidate', 'List', 'Party'][array_rand(['Candidate', 'List', 'Party'])];
                
                switch ($subjectType) {
                    case 'Candidate':
                        if ($candidates->count() === 0) continue 2;
                        $subject = $candidates->random();
                        break;
                    case 'List':
                        if ($lists->count() === 0) continue 2;
                        $subject = $lists->random();
                        break;
                    case 'Party':
                        if ($parties->count() === 0) continue 2;
                        $subject = $parties->random();
                        break;
                }

                $subjectId = $subjectType === 'Candidate' ? $subject->candidate_id : 
                             ($subjectType === 'List' ? $subject->list_id : $subject->party_id);

                DB::table('voter_opinion')->insert([
                    'opinion_id' => (string) Str::uuid(),
                    'voter_id' => $voter->voter_id,
                    'election_id' => $election->election_id,
                    'subject_type' => $subjectType,
                    'subject_id' => $subjectId,
                    'sentiment' => $sentiments[array_rand($sentiments)],
                    'survey_date' => now()->subDays(rand(1, 90))->format('Y-m-d'),
                    'notes' => rand(1, 3) === 1 ? 'Survey conducted via phone interview' : null,
                    'recorded_by' => $users->count() > 0 ? $users->random()->id : null,
                    'created_at' => now()->subDays(rand(1, 90)),
                    'updated_at' => now()->subDays(rand(0, 45)),
                ]);
            }
        }

        $this->command->info('Voter opinions seeded successfully!');
    }
}
