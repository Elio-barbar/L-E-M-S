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
        $lastNamesAr = ['خوري', 'حداد', 'سلامة', 'نصرالله', 'الحريري', 'جعجع', 'عون', 'فرنجية', 
                        'الجميل', 'شمعون', 'فرنجية', 'بري', 'جنبلاط', 'أرسلان'];
        $lastNamesEn = ['Khoury', 'Haddad', 'Salameh', 'Nasrallah', 'Hariri', 'Geagea', 'Aoun', 'Frem', 
                        'Gemayel', 'Chamoun', 'Frangieh', 'Berri', 'Jumblatt', 'Arslan'];
        
        // Get some districts
        $districts = DB::table('district')->limit(5)->get();
        
        if ($districts->count() === 0) {
            $this->command->error('Districts must be seeded first!');
            return;
        }

        // Create 50 sample voters
        for ($i = 0; $i < 50; $i++) {
            $idx = array_rand($firstNamesEn);
            $lidx = array_rand($lastNamesEn);
            $district = $districts[array_rand($districts->toArray())];
            
            $birthYear = rand(1960, 2003); // Must be 18+ by 2021
            
            DB::table('voter')->insert([
                'voter_id' => (string) Str::uuid(),
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'full_name_ar' => $firstNamesAr[$idx] . ' ' . $lastNamesAr[$lidx],
                'full_name_en' => $firstNamesEn[$idx] . ' ' . $lastNamesEn[$lidx],
                'dob' => sprintf('%d-%02d-%02d', $birthYear, rand(1, 12), rand(1, 28)),
                'gender' => rand(0, 1) ? 'M' : 'F',
                'religion_community' => ['Maronite', 'Sunni', 'Shiite', 'Druze', 'Greek Orthodox'][array_rand(['Maronite', 'Sunni', 'Shiite', 'Druze', 'Greek Orthodox'])],
                'domicile_district_code' => $district->code,
                'phone' => '+961' . rand(70000000, 79999999),
                'disability' => rand(1, 20) === 1, // 5% have disability
                'preferred_lang' => ['ar', 'en', 'fr'][array_rand(['ar', 'en', 'fr'])],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Voters seeded successfully!');
    }
}
