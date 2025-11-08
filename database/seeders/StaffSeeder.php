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

        $firstNamesAr = ['محمد', 'علي', 'حسن', 'أحمد', 'فاطمة', 'زينب', 'مريم', 'جورج', 'أنطوان', 'بيار'];
        $firstNamesEn = ['Ahmad', 'Mohammad', 'Ali', 'Hassan', 'Fatima', 'Zeinab', 'Maria', 'Georges', 'Antoine', 'Pierre'];
        
        $middleNamesAr = ['أحمد', 'علي', 'حسن', 'يوسف', 'جورج', 'ميشال'];
        $middleNamesEn = ['Ahmad', 'Ali', 'Hassan', 'Youssef', 'Georges', 'Michel'];
        
        $lastNamesAr = ['خوري', 'حداد', 'سالم', 'نصار', 'الحريري', 'عون', 'الجميل', 'شمعون', 'بري', 'جنبلاط'];
        $lastNamesEn = ['Khoury', 'Haddad', 'Salem', 'Nassar', 'Hariri', 'Aoun', 'Gemayel', 'Chamoun', 'Berri', 'Jumblatt'];

        $duties = ['Opening', 'Voting', 'Counting', 'IT', 'Security'];
        $roleTypes = ['Manager', 'Clerk', 'Security', 'IT'];

        // Get some users to link to staff (optional - some staff may not have user accounts)
        $users = DB::table('user')->limit(20)->get();

        // Create 50 staff members with split names
        $staffIds = [];
        $userIndex = 0;
        
        for ($i = 0; $i < 50; $i++) {
            $fidx = array_rand($firstNamesEn);
            $midx = array_rand($middleNamesEn);
            $lidx = array_rand($lastNamesEn);
            
            $staffId = (string) Str::uuid();
            $staffIds[] = $staffId;

            DB::table('staff')->insert([
                'staff_id' => $staffId,
                'user_id' => ($users->count() > 0 && $userIndex < $users->count()) ? $users[$userIndex++]->user_id : null,
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'first_name_ar' => $firstNamesAr[$fidx],
                'middle_name_ar' => $middleNamesAr[$midx],
                'last_name_ar' => $lastNamesAr[$lidx],
                'first_name_en' => $firstNamesEn[$fidx],
                'middle_name_en' => $middleNamesEn[$midx],
                'last_name_en' => $lastNamesEn[$lidx],
                'role_type' => $roleTypes[array_rand($roleTypes)],
                'contact_phone' => '+961' . rand(70000000, 79999999),
                'email' => strtolower($firstNamesEn[$fidx] . '.' . $lastNamesEn[$lidx] . rand(1, 999) . '@elections.gov.lb'),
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
                ]);
            }
        }

        $this->command->info('Staff and Staff Assignments seeded successfully!');
    }
}
