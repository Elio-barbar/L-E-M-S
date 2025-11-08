<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        $stations = DB::table('polling_station')->limit(10)->get();

        if (!$election) {
            $this->command->error('Elections must be seeded first!');
            return;
        }

        $categories = ['Fraud', 'Violence', 'Intimidation', 'Procedural', 'Equipment', 'Other'];
        $filedByTypes = ['Voter', 'Candidate', 'List', 'Observer', 'Staff'];
        
        $descriptions = [
            'Observed irregularities in ballot counting process at polling station.',
            'Voters were intimidated by unauthorized individuals near the polling center.',
            'Witnessed suspicious activity during ballot box sealing procedures.',
            'Electoral commission staff did not follow proper identification verification procedures.',
            'Campaign materials were displayed within the prohibited distance from polling center.',
            'Registered voter was denied entry to polling station without proper justification.',
            'Ballot boxes were left unattended for extended period during transport.',
            'Multiple voters reported being told to vote for specific candidates by polling staff.',
            'Electronic voting equipment malfunctioned during peak voting hours.',
            'Unauthorized persons were seen handling ballot papers.',
        ];

        $statuses = ['Received', 'UnderReview', 'Resolved', 'Escalated'];
        $priorities = ['Low', 'Medium', 'High', 'Critical'];

        for ($i = 0; $i < 30; $i++) {
            $status = $statuses[array_rand($statuses)];
            $category = $categories[array_rand($categories)];
            $filedByType = $filedByTypes[array_rand($filedByTypes)];
            $station = $stations->count() > 0 ? $stations[array_rand($stations->toArray())] : null;
            
            // Aligned with SQL schema: only 11 fields
            DB::table('complaint')->insert([
                'complaint_id' => (string) Str::uuid(),
                'election_id' => $election->election_id,
                'filed_by_type' => $filedByType,
                'filed_by_ref' => (string) Str::uuid(), // Reference to voter/candidate/observer/staff
                'station_id' => $station ? $station->station_id : null,
                'filed_ts' => now()->subDays(rand(1, 60)),
                'category' => $category,
                'description' => $descriptions[array_rand($descriptions)],
                'evidence_url' => rand(0, 1) ? 'https://evidence.example.com/file-' . Str::random(8) . '.pdf' : null,
                'status' => $status,
                'priority' => $priorities[array_rand($priorities)],
            ]);
        }

        $this->command->info('30 Complaints seeded successfully (aligned with SQL schema)!');
    }
}
