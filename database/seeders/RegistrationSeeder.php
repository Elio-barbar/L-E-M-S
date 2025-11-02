<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        $voters = DB::table('voter')->get();
        $zones = DB::table('electoral_zone')->get();
        $districts = DB::table('district')->get();
        $stations = DB::table('polling_station')->get();

        if (!$election || $voters->count() === 0 || $stations->count() === 0) {
            $this->command->error('Election, Voters, and Polling Stations must be seeded first!');
            return;
        }

        $stationIndex = 0;
        
        foreach ($voters as $voter) {
            // Create voting eligibility for each voter
            $zone = $zones->random();
            $district = $districts->random();
            
            DB::table('voting_eligibility')->insert([
                'elig_id' => (string) Str::uuid(),
                'election_id' => $election->election_id,
                'voter_id' => $voter->voter_id,
                'zone_id' => $zone->zone_id,
                'district_id' => $district->district_id,
                'is_eligible' => rand(1, 100) > 5, // 95% are eligible
                'reason' => rand(1, 100) > 95 ? 'Age restriction' : null,
                'assigned_by_rule_version' => 'v1.0',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Register 80% of eligible voters
            if (rand(1, 100) <= 80) {
                $station = $stations[$stationIndex % $stations->count()];
                $stationIndex++;
                
                $votingStatus = ['Registered', 'Voted', 'Not Voted'][array_rand(['Registered', 'Voted', 'Not Voted'])];
                
                DB::table('registration')->insert([
                    'registration_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'voter_id' => $voter->voter_id,
                    'station_id' => $station->station_id,
                    'sequence_no' => rand(1, 500),
                    'registered_at_ts' => now()->subDays(rand(30, 180)),
                    'voting_status' => $votingStatus,
                    'voting_timestamp' => $votingStatus === 'Voted' ? '2022-05-15 ' . sprintf('%02d:%02d:00', rand(7, 18), rand(0, 59)) : null,
                    'created_at' => now()->subDays(rand(30, 180)),
                    'updated_at' => $votingStatus === 'Voted' ? '2022-05-15 ' . sprintf('%02d:%02d:00', rand(7, 18), rand(0, 59)) : now(),
                ]);
            }
        }

        $this->command->info('Voting Eligibility and Registrations seeded successfully!');
    }
}
