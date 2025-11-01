<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        $pollingStations = DB::table('polling_station')->get();

        if (!$election || $pollingStations->count() === 0) {
            $this->command->error('Elections and Polling Stations must be seeded first!');
            return;
        }

        $firstNames = ['Ahmad', 'Mohammad', 'Ali', 'Hassan', 'Fatima', 'Zeinab', 'Maria', 'Georges', 
                       'Antoine', 'Pierre', 'Sara', 'Layla', 'Rania', 'Nadia'];
        $lastNames = ['Khoury', 'Haddad', 'Salem', 'Nassar', 'Hariri', 'Aoun', 'Gemayel', 
                      'Chamoun', 'Berri', 'Jumblatt'];

        $duties = ['Opening', 'Voting', 'Counting', 'IT', 'Security'];
        $roleTypes = ['Manager', 'Clerk', 'Security', 'IT'];

        // Create 50 staff members
        $staffIds = [];
        for ($i = 0; $i < 50; $i++) {
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            
            $staffId = (string) Str::uuid();
            $staffIds[] = $staffId;

            $trainings = [
                ['name' => 'Electoral Procedures', 'date' => '2022-03-15', 'passed' => true],
                ['name' => 'Voter Registration', 'date' => '2022-03-20', 'passed' => true],
            ];

            DB::table('staff')->insert([
                'staff_id' => $staffId,
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'full_name' => $firstName . ' ' . $lastName,
                'role_type' => $roleTypes[array_rand($roleTypes)],
                'trainings_json' => json_encode($trainings),
                'contact_phone' => '+961' . rand(70000000, 79999999),
                'email' => strtolower($firstName . '.' . $lastName . rand(1, 999) . '@elections.gov.lb'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Assign staff to polling stations
        foreach ($pollingStations as $station) {
            // Each station gets 3-5 staff members with different duties
            $stationStaffCount = rand(3, 5);
            $assignedDuties = [];

            for ($i = 0; $i < $stationStaffCount; $i++) {
                $staffId = $staffIds[array_rand($staffIds)];
                
                // Try to assign unique duties
                $availableDuties = array_diff($duties, $assignedDuties);
                if (empty($availableDuties)) {
                    $duty = $duties[array_rand($duties)];
                } else {
                    $duty = $availableDuties[array_rand($availableDuties)];
                    $assignedDuties[] = $duty;
                }

                DB::table('staff_assignment')->insert([
                    'staff_asg_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'station_id' => $station->station_id,
                    'staff_id' => $staffId,
                    'duty' => $duty,
                    'shift_start_ts' => '2022-05-15 07:00:00',
                    'shift_end_ts' => '2022-05-15 19:00:00',
                    'created_at' => now()->subDays(rand(5, 30)),
                    'updated_at' => now()->subDays(rand(0, 15)),
                ]);
            }
        }

        $this->command->info('Staff and Staff Assignments seeded successfully!');
    }
}
