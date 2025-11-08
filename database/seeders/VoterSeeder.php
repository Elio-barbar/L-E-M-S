<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstNamesAr = ['محمد', 'علي', 'حسن', 'حسين', 'أحمد', 'فاطمة', 'زينب', 'مريم', 'سارة', 'ليلى',
                         'جورج', 'أنطوان', 'ميشال', 'بيار', 'ماري', 'تيريز', 'ريتا', 'نادية'];
        $firstNamesEn = ['Mohammad', 'Ali', 'Hassan', 'Hussein', 'Ahmad', 'Fatima', 'Zeinab', 'Mariam', 'Sara', 'Layla',
                         'Georges', 'Antoine', 'Michel', 'Pierre', 'Marie', 'Therese', 'Rita', 'Nadia'];
        
        $middleNamesAr = ['أحمد', 'علي', 'حسن', 'محمود', 'يوسف', 'إبراهيم', 'جورج', 'ميشال'];
        $middleNamesEn = ['Ahmad', 'Ali', 'Hassan', 'Mahmoud', 'Youssef', 'Ibrahim', 'Georges', 'Michel'];
        
        $lastNamesAr = ['خوري', 'حداد', 'سلامة', 'نصرالله', 'الحريري', 'جعجع', 'عون', 'فرنجية', 
                        'الجميل', 'شمعون', 'بري', 'جنبلاط', 'أرسلان'];
        $lastNamesEn = ['Khoury', 'Haddad', 'Salameh', 'Nasrallah', 'Hariri', 'Geagea', 'Aoun', 'Frangieh', 
                        'Gemayel', 'Chamoun', 'Berri', 'Jumblatt', 'Arslan'];
        
        // Get some districts
        $districts = DB::table('district')->limit(5)->get();
        
        if ($districts->count() === 0) {
            $this->command->error('Districts must be seeded first!');
            return;
        }

        // Create 50 sample voters with split names
        for ($i = 0; $i < 50; $i++) {
            $fidx = array_rand($firstNamesEn);
            $midx = array_rand($middleNamesEn);
            $lidx = array_rand($lastNamesEn);
            $district = $districts[array_rand($districts->toArray())];
            
            $birthYear = rand(1960, 2003); // Must be 18+ by 2021
            $gender = in_array($firstNamesEn[$fidx], ['Fatima', 'Zeinab', 'Mariam', 'Sara', 'Layla', 'Marie', 'Therese', 'Rita', 'Nadia']) ? 'F' : 'M';
            
            DB::table('voter')->insert([
                'voter_id' => (string) Str::uuid(),
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'first_name_ar' => $firstNamesAr[$fidx],
                'middle_name_ar' => $middleNamesAr[$midx],
                'last_name_ar' => $lastNamesAr[$lidx],
                'first_name_en' => $firstNamesEn[$fidx],
                'middle_name_en' => $middleNamesEn[$midx],
                'last_name_en' => $lastNamesEn[$lidx],
                'dob' => sprintf('%d-%02d-%02d', $birthYear, rand(1, 12), rand(1, 28)),
                'gender' => $gender,
                'religion_community' => ['Maronite', 'Sunni', 'Shia', 'Druze', 'Greek Orthodox'][array_rand(['Maronite', 'Sunni', 'Shia', 'Druze', 'Greek Orthodox'])],
                'domicile_district_id' => $district->district_id,
                'phone' => '+961' . rand(70000000, 79999999),
                'disability' => rand(1, 20) === 1, // 5% have disability
                'preferred_lang' => ['ar', 'en', 'fr'][array_rand(['ar', 'en', 'fr'])],
                'details' => rand(1, 3) === 1 ? 'Voter details: Additional information about registration.' : null,
            ]);
        }

        $this->command->info('Voters seeded successfully!');
    }
}
