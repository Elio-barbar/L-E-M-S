<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DelegateAccreditationSeeder extends Seeder
{
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PE-2022')->first();
        $lists = DB::table('list')->where('approved', true)->get();

        if (!$election || $lists->count() === 0) {
            $this->command->error('Election and approved list entities must be seeded first!');
            return;
        }

        // Clean up existing data to avoid duplicates
        DB::table('delegate_voter_assignments')->delete();
        DB::table('irregularity_reports')->delete();
        DB::table('delegate_checkins')->delete();
        DB::table('delegate_accreditation')->delete();
        // Note: We are not deleting users here to avoid breaking other relationships, 
        // but in a real seed refresh we might want to. 
        // For now, we'll just create new users and ignore the old ones (they will just be inactive users).

        // Create 2-4 delegate accreditations per list
        foreach ($lists as $list) {
            // Get stations in the list's zone
            $zoneDistricts = DB::table('zone_district')->where('zone_id', $list->zone_id)->pluck('district_id');
            $centers = DB::table('polling_center')->whereIn('district_id', $zoneDistricts)->pluck('center_id');
            $stations = DB::table('polling_station')->whereIn('center_id', $centers)->get();

            // Get voters in the zone to assign to delegates
            $votersInZone = DB::table('voter')
                ->join('registration', 'voter.voter_id', '=', 'registration.voter_id')
                ->join('polling_station', 'registration.station_id', '=', 'polling_station.station_id')
                ->join('polling_center', 'polling_station.center_id', '=', 'polling_center.center_id')
                ->join('district', 'polling_center.district_id', '=', 'district.district_id')
                ->whereIn('district.district_id', $zoneDistricts)
                ->select('voter.voter_id')
                ->distinct()
                ->limit(50) // Limit to 50 voters for assignment
                ->get();

            // Find a party associated with this list via candidates to assign to the delegate
            $partyId = DB::table('list_candidate')
                ->join('candidate_party', 'list_candidate.candidate_id', '=', 'candidate_party.candidate_id')
                ->where('list_candidate.list_id', $list->list_id)
                ->value('candidate_party.party_id');

            $numDelegates = rand(2, 4);
            
            for ($i = 0; $i < $numDelegates; $i++) {
                // Ensure unique badge number by including a random suffix
                $badgeNo = 'DEL-' . $list->list_no . '-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT) . '-' . Str::upper(Str::random(3));
                $stationId = $stations->isNotEmpty() ? $stations->random()->station_id : null;

                // Create a User for the Delegate
                $userId = (string) Str::uuid();
                $firstName = 'Delegate';
                $lastName = $list->list_no . '-' . ($i + 1);
                $username = 'delegate_' . strtolower($list->list_no) . '_' . ($i + 1) . '_' . Str::random(4);
                
                DB::table('user')->insert([
                    'user_id' => $userId,
                    'username' => $username,
                    'password_hash' => bcrypt('password'), // Default password
                    'first_name_en' => $firstName,
                    'last_name_en' => $lastName,
                    'first_name_ar' => 'مندوب',
                    'last_name_ar' => $list->list_no . '-' . ($i + 1),
                    'email' => 'delegate.' . strtolower($list->list_no) . '.' . ($i + 1) . '.' . Str::random(4) . '@example.com',
                    'phone' => '+961' . rand(10000000, 99999999),
                    'status' => 'active',
                    'party_id' => $partyId, // Linked to the party of the list
                ]);

                // Assign PARTY_DELEGATE role
                // Assuming role_id for PARTY_DELEGATE is known or we fetch it
                $roleId = DB::table('role')->where('name', 'PARTY_DELEGATE')->value('role_id');
                if ($roleId) {
                    DB::table('role_assignment')->insert([
                        'assignment_id' => (string) Str::uuid(),
                        'user_id' => $userId,
                        'role_id' => $roleId,
                        'scope_type' => 'global', // or zone/station specific
                        'assigned_at' => now(),
                    ]);
                }

                // Create Accreditation
                DB::table('delegate_accreditation')->insert([
                    'acc_id' => (string) Str::uuid(),
                    'user_id' => $userId,
                    'election_id' => $election->election_id,
                    'list_id' => $list->list_id,
                    'station_id' => $stationId,
                    'issuing_auth' => 'Electoral Supervisory Commission',
                    'badge_no' => $badgeNo,
                    'valid_from' => '2022-05-01 00:00:00',
                    'valid_to' => '2022-05-31 23:59:59',
                ]);

                // Assign Voters to Delegate
                if ($votersInZone->isNotEmpty()) {
                    $assignedVoters = $votersInZone->random(min(5, $votersInZone->count()));
                    foreach ($assignedVoters as $voter) {
                        DB::table('delegate_voter_assignments')->insert([
                            'assignment_id' => (string) Str::uuid(),
                            'user_id' => $userId,
                            'voter_id' => $voter->voter_id,
                            'election_id' => $election->election_id,
                            'status' => 'assigned',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                // Create Check-in (Simulated)
                if ($stationId && rand(0, 1)) {
                    DB::table('delegate_checkins')->insert([
                        'checkin_id' => (string) Str::uuid(),
                        'user_id' => $userId,
                        'station_id' => $stationId,
                        'checkin_time' => now()->subHours(rand(1, 12)),
                        'location_lat' => 33.8 + (rand(-100, 100) / 1000),
                        'location_long' => 35.5 + (rand(-100, 100) / 1000),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                // Create Irregularity Report (Simulated)
                if ($stationId && rand(0, 10) > 8) { // 20% chance
                    DB::table('irregularity_reports')->insert([
                        'report_id' => (string) Str::uuid(),
                        'user_id' => $userId,
                        'station_id' => $stationId,
                        'election_id' => $election->election_id,
                        'type' => ['fraud', 'procedural', 'violence', 'other'][rand(0, 3)],
                        'description' => 'Simulated irregularity report description.',
                        'status' => 'pending',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $this->command->info('Delegate accreditations seeded successfully!');
    }
}
