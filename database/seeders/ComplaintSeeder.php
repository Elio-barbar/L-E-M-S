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
        $users = DB::table('users')->limit(5)->get();
        $stations = DB::table('polling_station')->limit(10)->get();

        if (!$election || $users->count() === 0) {
            $this->command->error('Elections and Users must be seeded first!');
            return;
        }

        $categories = ['Fraud', 'Violence', 'Intimidation', 'Procedural', 'Equipment', 'Other'];
        $filedByTypes = ['Voter', 'Candidate', 'Observer', 'Staff'];
        
        $descriptions = [
            'Observed irregularities in ballot counting process at polling station.',
            'Voters were intimidated by unauthorized individuals near the polling center.',
            'Witnessed suspicious activity during ballot box sealing procedures.',
            'Electoral commission staff did not follow proper identification verification procedures.',
            'Campaign materials were displayed within the prohibited distance from polling center.',
            'Registered voter was denied entry to polling station without proper justification.',
            'Ballot boxes were left unattended for extended period during transport.',
            'Multiple voters reported being told to vote for specific candidates by polling staff.',
        ];

        $statuses = ['Received', 'UnderReview', 'Resolved', 'Escalated'];
        $priorities = ['Low', 'Medium', 'High', 'Critical'];

        for ($i = 0; $i < 30; $i++) {
            $status = $statuses[array_rand($statuses)];
            $category = $categories[array_rand($categories)];
            $filedByType = $filedByTypes[array_rand($filedByTypes)];
            $user = $users->count() > 0 ? $users[array_rand($users->toArray())] : null;
            $station = $stations->count() > 0 ? $stations[array_rand($stations->toArray())] : null;
            
            DB::table('complaint')->insert([
                'complaint_id' => (string) Str::uuid(),
                'election_id' => $election->election_id,
                'filed_by_type' => $filedByType,
                'filed_by_ref' => (string) Str::uuid(),
                'filed_by' => $user ? $user->id : null,
                'station_id' => $station ? $station->station_id : null,
                'polling_station_id' => $station ? $station->station_id : null,
                'filed_ts' => now()->subDays(rand(1, 60)),
                'filed_at' => now()->subDays(rand(1, 60)),
                'category' => $category,
                'complaint_type' => $category . ' - Type ' . rand(1, 5),
                'complainant_name' => 'Complainant ' . ($i + 1),
                'complainant_contact' => '+961' . rand(70000000, 79999999),
                'description' => $descriptions[array_rand($descriptions)],
                'evidence_url' => rand(0, 1) ? 'https://evidence.example.com/file-' . Str::random(8) : null,
                'evidence' => rand(0, 1) ? json_encode(['photos' => ['photo1.jpg', 'photo2.jpg']]) : null,
                'status' => $status,
                'priority' => $priorities[array_rand($priorities)],
                'created_at' => now()->subDays(rand(1, 60)),
                'updated_at' => now()->subDays(rand(0, 30)),
            ]);
        }

        $this->command->info('Complaints seeded successfully!');
    }
}
