<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CandidateSeeder extends Seeder
{
    public function run(): void
    {
        $firstNamesAr = ['محمد', 'علي', 'حسن', 'حسين', 'أحمد', 'فاطمة', 'زينب', 'مريم', 'سارة', 'ليلى',
                         'جورج', 'أنطوان', 'ميشال', 'بيار', 'ماري', 'تيريز', 'ريتا', 'نادية', 'يوسف', 'كريم'];
        $firstNamesEn = ['Mohammad', 'Ali', 'Hassan', 'Hussein', 'Ahmad', 'Fatima', 'Zeinab', 'Mariam', 'Sara', 'Layla',
                         'Georges', 'Antoine', 'Michel', 'Pierre', 'Marie', 'Therese', 'Rita', 'Nadia', 'Youssef', 'Karim'];
        
        $middleNamesAr = ['أحمد', 'علي', 'حسن', 'محمود', 'يوسف', 'إبراهيم', 'جورج', 'ميشال', 'أنطوان', 'بيار'];
        $middleNamesEn = ['Ahmad', 'Ali', 'Hassan', 'Mahmoud', 'Youssef', 'Ibrahim', 'Georges', 'Michel', 'Antoine', 'Pierre'];
        
        $lastNamesAr = ['خوري', 'حداد', 'سلامة', 'نصرالله', 'الحريري', 'جعجع', 'عون', 'فرنجية', 
                        'الجميل', 'شمعون', 'بري', 'جنبلاط', 'أرسلان', 'المر', 'باسيل', 'قرداحي'];
        $lastNamesEn = ['Khoury', 'Haddad', 'Salameh', 'Nasrallah', 'Hariri', 'Geagea', 'Aoun', 'Frangieh', 
                        'Gemayel', 'Chamoun', 'Berri', 'Jumblatt', 'Arslan', 'Murr', 'Bassil', 'Kordahi'];
        
        $communities = ['Maronite', 'Sunni', 'Shia', 'Druze', 'Greek Orthodox', 'Greek Catholic', 'Armenian Orthodox'];
        $educations = [
            'Bachelor of Law', 
            'Master of Business Administration', 
            'PhD in Political Science',
            'Bachelor of Engineering',
            'Master of Public Administration',
            'Doctor of Medicine',
            'Bachelor of Economics'
        ];

        // Create 30 candidates with split names
        for ($i = 0; $i < 30; $i++) {
            $fidx = array_rand($firstNamesEn);
            $midx = array_rand($middleNamesEn);
            $lidx = array_rand($lastNamesEn);
            
            $gender = in_array($firstNamesEn[$fidx], ['Fatima', 'Zeinab', 'Mariam', 'Sara', 'Layla', 'Marie', 'Therese', 'Rita', 'Nadia']) ? 'F' : 'M';
            
            DB::table('candidate')->insert([
                'candidate_id' => (string) Str::uuid(),
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'first_name_ar' => $firstNamesAr[$fidx],
                'middle_name_ar' => $middleNamesAr[$midx],
                'last_name_ar' => $lastNamesAr[$lidx],
                'first_name_en' => $firstNamesEn[$fidx],
                'middle_name_en' => $middleNamesEn[$midx],
                'last_name_en' => $lastNamesEn[$lidx],
                'dob' => sprintf('%d-%02d-%02d', rand(1960, 1995), rand(1, 12), rand(1, 28)),
                'gender' => $gender,
                'religion_community' => $communities[array_rand($communities)],
                'photo_url' => 'https://example.com/photos/candidate_' . ($i + 1) . '.jpg',
                'education' => $educations[array_rand($educations)],
                'contact_email' => strtolower($firstNamesEn[$fidx] . '.' . $lastNamesEn[$lidx]) . '@example.com',
                'phone' => '+961' . rand(70000000, 79999999),
                'website' => 'https://www.' . strtolower($firstNamesEn[$fidx] . $lastNamesEn[$lidx]) . '.com',
                'status' => rand(1, 100) > 10 ? 'Approved' : (rand(1, 2) === 1 ? 'Rejected' : 'Withdrawn'),
            ]);
        }

        $this->command->info('Candidates seeded successfully!');
    }
}
