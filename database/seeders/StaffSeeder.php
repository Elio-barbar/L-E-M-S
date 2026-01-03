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
        if (DB::table('staff')->count() > 20) {
            $this->command->info('Staff already seeded. Skipping.');
            return;
        }
        $election = DB::table('election')->where('code', 'PE-2022')->first();
        $pollingStations = DB::table('polling_station')->get();

        if (!$election || $pollingStations->count() === 0) {
            $this->command->error('Elections and Polling Stations must be seeded first!');
            return;
        }

        // Real staff members like the ones you provided
        $realStaff = [
            ['first_name_en' => 'Jean-Pierre', 'middle_name_en' => 'Georges', 'last_name_en' => 'Nader',
             'first_name_ar' => 'جان بيار', 'middle_name_ar' => 'جورج', 'last_name_ar' => 'نادر',
             'role_type' => 'Manager'],
            ['first_name_en' => 'Antoine', 'middle_name_en' => 'Boutros', 'last_name_en' => 'Khoury',
             'first_name_ar' => 'أنطوان', 'middle_name_ar' => 'بطرس', 'last_name_ar' => 'خوري',
             'role_type' => 'Clerk'],
            ['first_name_en' => 'Rita', 'middle_name_en' => 'Elias', 'last_name_en' => 'Haddad',
             'first_name_ar' => 'ريتا', 'middle_name_ar' => 'الياس', 'last_name_ar' => 'حداد',
             'role_type' => 'Clerk'],
            ['first_name_en' => 'Elie', 'middle_name_en' => 'Joseph', 'last_name_en' => 'Sarkis',
             'first_name_ar' => 'إيلي', 'middle_name_ar' => 'جوزيف', 'last_name_ar' => 'سركيس',
             'role_type' => 'IT'],
        ];

        // More realistic Lebanese staff names
        $maleFirstNamesEn = ['Antoine', 'Georges', 'Pierre', 'Michel', 'Elie', 'Joseph', 'Samir', 'Fadi', 'Tony', 'Karim',
                              'Ahmad', 'Mohammad', 'Ali', 'Hassan', 'Bilal', 'Youssef', 'Walid', 'Rami', 'Sami', 'Nabil'];
        $maleFirstNamesAr = ['أنطوان', 'جورج', 'بيار', 'ميشال', 'إيلي', 'جوزيف', 'سمير', 'فادي', 'طوني', 'كريم',
                              'أحمد', 'محمد', 'علي', 'حسن', 'بلال', 'يوسف', 'وليد', 'رامي', 'سامي', 'نبيل'];
        
        $femaleFirstNamesEn = ['Rita', 'Marie', 'Therese', 'Nicole', 'Nadia', 'Maya', 'Rola', 'Carla', 'Lina', 'Hala',
                                'Fatima', 'Zeinab', 'Sara', 'Layla', 'Rima', 'Dima', 'Nour', 'Jana', 'Lea', 'Mira'];
        $femaleFirstNamesAr = ['ريتا', 'ماري', 'تيريز', 'نيكول', 'نادية', 'مايا', 'رولا', 'كارلا', 'لينا', 'هالة',
                                'فاطمة', 'زينب', 'سارة', 'ليلى', 'ريما', 'ديما', 'نور', 'جنى', 'ليا', 'ميرا'];
        
        $middleNamesAr = ['أحمد', 'علي', 'حسن', 'يوسف', 'جورج', 'ميشال', 'أنطوان', 'بطرس', 'الياس', 'طوني',
                          'سامي', 'فريد', 'كريم', 'وليد', 'نبيل', 'رياض', 'غسان', 'باسم', 'عماد', 'جوزيف'];
        $middleNamesEn = ['Ahmad', 'Ali', 'Hassan', 'Youssef', 'Georges', 'Michel', 'Antoine', 'Boutros', 'Elias', 'Tony',
                          'Sami', 'Farid', 'Karim', 'Walid', 'Nabil', 'Riyad', 'Ghassan', 'Bassam', 'Imad', 'Joseph'];
        
        $lastNamesAr = ['خوري', 'حداد', 'نادر', 'سركيس', 'كرم', 'نصار', 'سعد', 'عون', 'الجميل', 'فرنجية',
                        'طرابلسي', 'ضو', 'بشارة', 'معوض', 'الخازن', 'السيد', 'كنعان', 'عبيد', 'غانم', 'رعد'];
        $lastNamesEn = ['Khoury', 'Haddad', 'Nader', 'Sarkis', 'Karam', 'Nassar', 'Saad', 'Aoun', 'Gemayel', 'Frangieh',
                        'Traboulsi', 'Daou', 'Bechara', 'Moawad', 'Khazin', 'Sayyed', 'Kanaan', 'Obeid', 'Ghanem', 'Raad'];

        $duties = ['Opening', 'Voting', 'Counting', 'IT', 'Security'];
        $roleTypes = ['Manager', 'Clerk', 'Security', 'IT'];

        // Get some users to link to staff (optional - some staff may not have user accounts)
        $users = DB::table('user')->get();

        // Create staff IDs array
        $staffIds = [];
        
        // Find admin user to link to the Manager
        $adminUser = DB::table('user')->where('username', 'admin')->first();
        $otherUsers = DB::table('user')->where('username', '!=', 'admin')->get();
        $userIndex = 0;

        // Insert predefined real staff
        foreach ($realStaff as $staff) {
            $staffId = (string) Str::uuid();
            $staffIds[] = $staffId;

            // Assign admin to the first staff (Manager), others to random users
            if ($staff['role_type'] === 'Manager' && $adminUser) {
                $userId = $adminUser->user_id;
            } else {
                $userId = ($otherUsers->count() > 0 && $userIndex < $otherUsers->count()) ? $otherUsers[$userIndex++]->user_id : null;
            }

            DB::table('staff')->insert([
                'staff_id' => $staffId,
                'user_id' => $userId,
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'first_name_ar' => $staff['first_name_ar'],
                'middle_name_ar' => $staff['middle_name_ar'],
                'last_name_ar' => $staff['last_name_ar'],
                'first_name_en' => $staff['first_name_en'],
                'middle_name_en' => $staff['middle_name_en'],
                'last_name_en' => $staff['last_name_en'],
                'role_type' => $staff['role_type'],
                'contact_phone' => '+961' . rand(70000000, 79999999),
                'email' => strtolower(str_replace(['-', ' '], '', $staff['first_name_en']) . '.' . $staff['last_name_en']) . '@elections.gov.lb',
            ]);

            // Sync staff_id to user table
            if ($userId) {
                DB::table('user')->where('user_id', $userId)->update(['staff_id' => $staffId]);
            }
        }
        
        // Create 50 additional staff members with realistic names
        for ($i = 0; $i < 50; $i++) {
            $gender = rand(0, 1) ? 'M' : 'F';
            
            if ($gender === 'M') {
                $fidx = array_rand($maleFirstNamesEn);
                $firstNameEn = $maleFirstNamesEn[$fidx];
                $firstNameAr = $maleFirstNamesAr[$fidx];
            } else {
                $fidx = array_rand($femaleFirstNamesEn);
                $firstNameEn = $femaleFirstNamesEn[$fidx];
                $firstNameAr = $femaleFirstNamesAr[$fidx];
            }

            $midx = array_rand($middleNamesEn);
            $middleNameEn = $middleNamesEn[$midx];
            $middleNameAr = $middleNamesAr[$midx];

            $lidx = array_rand($lastNamesEn);
            $lastNameEn = $lastNamesEn[$lidx];
            $lastNameAr = $lastNamesAr[$lidx];

            $staffId = (string) Str::uuid();
            $staffIds[] = $staffId;

            $userId = ($users->count() > 0 && $userIndex < $users->count()) ? $users[$userIndex++]->user_id : null;

            DB::table('staff')->insert([
                'staff_id' => $staffId,
                'user_id' => $userId,
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'first_name_ar' => $firstNameAr,
                'middle_name_ar' => $middleNameAr,
                'last_name_ar' => $lastNameAr,
                'first_name_en' => $firstNameEn,
                'middle_name_en' => $middleNameEn,
                'last_name_en' => $lastNameEn,
                'role_type' => $roleTypes[array_rand($roleTypes)],
                'contact_phone' => '+961' . rand(70000000, 79999999),
                'email' => strtolower($firstNameEn . '.' . $lastNameEn) . rand(1, 99) . '@elections.gov.lb',
            ]);

            // Sync staff_id to user table
            if ($userId) {
                DB::table('user')->where('user_id', $userId)->update(['staff_id' => $staffId]);
            }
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

        $this->command->info('Staff and Staff Assignments seeded successfully with realistic Lebanese names!');
    }
}
