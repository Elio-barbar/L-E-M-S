<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ElectionPhaseSeeder extends Seeder
{
    public function run(): void
    {
        // Get the PARL-2022 election
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        
        if (!$election) {
            $this->command->error('Election must be seeded first!');
            return;
        }

        $phases = [
            [
                'name' => 'Registration',
                'start_ts' => '2022-01-01 08:00:00',
                'end_ts' => '2022-02-28 18:00:00',
                'status' => 'Closed',
                'remarks' => 'Voter registration period for 2022 parliamentary elections',
            ],
            [
                'name' => 'Campaign',
                'start_ts' => '2022-03-01 00:00:00',
                'end_ts' => '2022-05-13 23:59:59',
                'status' => 'Closed',
                'remarks' => 'Official campaign period - 73 days',
            ],
            [
                'name' => 'Silence',
                'start_ts' => '2022-05-14 00:00:00',
                'end_ts' => '2022-05-14 23:59:59',
                'status' => 'Closed',
                'remarks' => 'Pre-election silence period (24 hours before voting)',
            ],
            [
                'name' => 'Voting',
                'start_ts' => '2022-05-15 07:00:00',
                'end_ts' => '2022-05-15 19:00:00',
                'status' => 'Closed',
                'remarks' => 'Election day voting hours',
            ],
            [
                'name' => 'Counting',
                'start_ts' => '2022-05-15 19:00:00',
                'end_ts' => '2022-05-16 06:00:00',
                'status' => 'Closed',
                'remarks' => 'Vote counting and preliminary results',
            ],
            [
                'name' => 'Appeals',
                'start_ts' => '2022-05-16 08:00:00',
                'end_ts' => '2022-05-26 18:00:00',
                'status' => 'Closed',
                'remarks' => '10-day appeal period for complaints and challenges',
            ],
            [
                'name' => 'Certification',
                'start_ts' => '2022-05-27 09:00:00',
                'end_ts' => '2022-05-31 17:00:00',
                'status' => 'Closed',
                'remarks' => 'Official certification of election results',
            ],
        ];

        foreach ($phases as $phase) {
            DB::table('election_phase')->insert([
                'phase_id' => (string) Str::uuid(),
                'election_id' => $election->election_id,
                'name' => $phase['name'],
                'start_ts' => $phase['start_ts'],
                'end_ts' => $phase['end_ts'],
                'status' => $phase['status'],
                'remarks' => $phase['remarks'],
            ]);
        }

        // Also create phases for MUNI-2024 election
        $muniElection = DB::table('election')->where('code', 'MUNI-2024')->first();
        
        if ($muniElection) {
            $muniPhases = [
                [
                    'name' => 'Registration',
                    'start_ts' => '2024-01-15 08:00:00',
                    'end_ts' => '2024-03-15 18:00:00',
                    'status' => 'Active',
                    'remarks' => 'Voter registration for municipal elections',
                ],
                [
                    'name' => 'Campaign',
                    'start_ts' => '2024-04-01 00:00:00',
                    'end_ts' => '2024-05-24 23:59:59',
                    'status' => 'Planned',
                    'remarks' => 'Municipal election campaign period',
                ],
                [
                    'name' => 'Silence',
                    'start_ts' => '2024-05-25 00:00:00',
                    'end_ts' => '2024-05-25 23:59:59',
                    'status' => 'Planned',
                    'remarks' => 'Pre-election silence period',
                ],
                [
                    'name' => 'Voting',
                    'start_ts' => '2024-05-26 07:00:00',
                    'end_ts' => '2024-05-26 19:00:00',
                    'status' => 'Planned',
                    'remarks' => 'Municipal election day',
                ],
                [
                    'name' => 'Counting',
                    'start_ts' => '2024-05-26 19:00:00',
                    'end_ts' => '2024-05-27 06:00:00',
                    'status' => 'Planned',
                    'remarks' => 'Vote counting',
                ],
            ];

            foreach ($muniPhases as $phase) {
                DB::table('election_phase')->insert([
                    'phase_id' => (string) Str::uuid(),
                    'election_id' => $muniElection->election_id,
                    'name' => $phase['name'],
                    'start_ts' => $phase['start_ts'],
                    'end_ts' => $phase['end_ts'],
                    'status' => $phase['status'],
                    'remarks' => $phase['remarks'],
                ]);
            }
        }

        $this->command->info('Election phases seeded successfully!');
    }
}
