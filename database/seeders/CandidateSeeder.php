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
        $lastNamesAr = ['خوري', 'حداد', 'سلامة', 'نصرالله', 'الحريري', 'جعجع', 'عون', 'فرنجية', 
                        'الجميل', 'شمعون', 'بري', 'جنبلاط', 'أرسلان', 'المر', 'باسيل', 'قرداحي'];
        $lastNamesEn = ['Khoury', 'Haddad', 'Salameh', 'Nasrallah', 'Hariri', 'Geagea', 'Aoun', 'Frem', 
                        'Gemayel', 'Chamoun', 'Berri', 'Jumblatt', 'Arslan', 'Murr', 'Bassil', 'Kordahi'];
        
        $communities = ['Maronite', 'Sunni', 'Shiite', 'Druze', 'Greek Orthodox', 'Greek Catholic', 'Armenian Orthodox'];
        $educations = [
            'Bachelor of Law', 
            'Master of Business Administration', 
            'PhD in Political Science',
            'Bachelor of Engineering',
            'Master of Public Administration',
            'Doctor of Medicine',
            'Bachelor of Economics'
        ];

        // Create 30 candidates
        for ($i = 0; $i < 30; $i++) {
            $idx = array_rand($firstNamesEn);
            $lidx = array_rand($lastNamesEn);
            $gender = in_array($firstNamesEn[$idx], ['Fatima', 'Zeinab', 'Mariam', 'Sara', 'Layla', 'Marie', 'Therese', 'Rita', 'Nadia']) ? 'F' : 'M';
            
            DB::table('candidate')->insert([
                'candidate_id' => (string) Str::uuid(),
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'full_name_ar' => $firstNamesAr[$idx] . ' ' . $lastNamesAr[$lidx],
                'full_name_en' => $firstNamesEn[$idx] . ' ' . $lastNamesEn[$lidx],
                'dob' => sprintf('%d-%02d-%02d', rand(1960, 1995), rand(1, 12), rand(1, 28)),
                'gender' => $gender,
                'religion_community' => $communities[array_rand($communities)],
                'photo_url' => 'https://example.com/photos/candidate_' . ($i + 1) . '.jpg',
                'education' => $educations[array_rand($educations)],
                'contact_email' => strtolower($firstNamesEn[$idx] . '.' . $lastNamesEn[$lidx]) . '@example.com',
                'phone' => '+961' . rand(70000000, 79999999),
                'website' => 'https://www.' . strtolower($firstNamesEn[$idx] . $lastNamesEn[$lidx]) . '.com',
                'status' => rand(1, 100) > 10 ? 'Approved' : (rand(1, 2) === 1 ? 'Rejected' : 'Withdrawn'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Candidates seeded successfully!');
    }
}
