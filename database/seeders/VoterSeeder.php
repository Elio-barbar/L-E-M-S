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
        // Only skip if we have a significant number of voters, otherwise assume partial seed and continue
        if (DB::table('voter')->count() > 1000) {
            $this->command->info('Voters already seeded. Skipping.');
            return;
        }
        // Realistic Lebanese voters (like the ones you provided)
        $realVoters = [
            ['first_name_en' => 'Michel', 'middle_name_en' => 'Antoine', 'last_name_en' => 'Aoun',
             'first_name_ar' => 'ميشال', 'middle_name_ar' => 'أنطوان', 'last_name_ar' => 'عون',
             'dob' => '1985-03-15', 'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Mireille', 'middle_name_en' => 'Youssef', 'last_name_en' => 'Gemayel',
             'first_name_ar' => 'ميراي', 'middle_name_ar' => 'يوسف', 'last_name_ar' => 'الجميّل',
             'dob' => '1992-07-22', 'gender' => 'F', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Georges', 'middle_name_en' => 'Elias', 'last_name_en' => 'Haddad',
             'first_name_ar' => 'جورج', 'middle_name_ar' => 'الياس', 'last_name_ar' => 'حداد',
             'dob' => '1960-11-01', 'gender' => 'M', 'religion_community' => 'Greek Orthodox'],
            ['first_name_en' => 'Sylvie', 'middle_name_en' => 'Hagop', 'last_name_en' => 'Terzian',
             'first_name_ar' => 'سيلفي', 'middle_name_ar' => 'هاغوب', 'last_name_ar' => 'ترزيان',
             'dob' => '1978-05-30', 'gender' => 'F', 'religion_community' => 'Armenian Orthodox'],
        ];

        // More realistic Lebanese names
        $maleFirstNamesEn = ['Michel', 'Georges', 'Antoine', 'Pierre', 'Elias', 'Joseph', 'Tony', 'Sami', 'Elie', 'Fadi',
                              'Mohammad', 'Ali', 'Hassan', 'Hussein', 'Ahmad', 'Youssef', 'Ibrahim', 'Karim', 'Walid', 'Samir'];
        $maleFirstNamesAr = ['ميشال', 'جورج', 'أنطوان', 'بيار', 'الياس', 'جوزيف', 'طوني', 'سامي', 'إيلي', 'فادي',
                              'محمد', 'علي', 'حسن', 'حسين', 'أحمد', 'يوسف', 'إبراهيم', 'كريم', 'وليد', 'سمير'];
        
        $femaleFirstNamesEn = ['Marie', 'Rita', 'Therese', 'Nadia', 'Mireille', 'Sylvie', 'Rola', 'Maya', 'Nicole', 'Carla',
                                'Fatima', 'Zeinab', 'Mariam', 'Sara', 'Layla', 'Rima', 'Hala', 'Dima', 'Lina', 'Nour'];
        $femaleFirstNamesAr = ['ماري', 'ريتا', 'تيريز', 'نادية', 'ميراي', 'سيلفي', 'رولا', 'مايا', 'نيكول', 'كارلا',
                                'فاطمة', 'زينب', 'مريم', 'سارة', 'ليلى', 'ريما', 'هالة', 'ديما', 'لينا', 'نور'];
        
        $middleNamesAr = ['أحمد', 'علي', 'حسن', 'يوسف', 'إبراهيم', 'جورج', 'ميشال', 'أنطوان', 'بيار', 'الياس', 
                          'طوني', 'سامي', 'كريم', 'وليد', 'باسم', 'فريد', 'رياض', 'نبيل', 'عماد', 'غسان'];
        $middleNamesEn = ['Ahmad', 'Ali', 'Hassan', 'Youssef', 'Ibrahim', 'Georges', 'Michel', 'Antoine', 'Pierre', 'Elias',
                          'Tony', 'Sami', 'Karim', 'Walid', 'Bassam', 'Farid', 'Riyad', 'Nabil', 'Imad', 'Ghassan'];
        
        $lastNamesAr = ['خوري', 'حداد', 'سلامة', 'الحريري', 'جعجع', 'عون', 'فرنجية', 'الجميل', 'شمعون', 'بري', 
                        'جنبلاط', 'أرسلان', 'المر', 'باسيل', 'كرم', 'نصار', 'سعد', 'طرابلسي', 'ضو', 'زغيب',
                        'ترزيان', 'بشارة', 'حاج', 'معوض', 'الخازن', 'السيد', 'كنعان', 'عبيد', 'غانم', 'رعد'];
        $lastNamesEn = ['Khoury', 'Haddad', 'Salameh', 'Hariri', 'Geagea', 'Aoun', 'Frangieh', 'Gemayel', 'Chamoun', 'Berri',
                        'Jumblatt', 'Arslan', 'Murr', 'Bassil', 'Karam', 'Nassar', 'Saad', 'Traboulsi', 'Daou', 'Zgheib',
                        'Terzian', 'Bechara', 'Hajj', 'Moawad', 'Khazin', 'Sayyed', 'Kanaan', 'Obeid', 'Ghanem', 'Raad'];
        
        $communities = ['Maronite', 'Sunni', 'Shia', 'Druze', 'Greek Orthodox', 'Greek Catholic', 'Armenian Orthodox', 'Armenian Catholic'];

        // Get some districts
        $districts = DB::table('district')->limit(10)->get();
        
        if ($districts->count() === 0) {
            $this->command->error('Districts must be seeded first!');
            return;
        }

        // Insert predefined real voters
        foreach ($realVoters as $voter) {
            $district = $districts[array_rand($districts->toArray())];
            
            DB::table('voter')->insert([
                'voter_id' => (string) Str::uuid(),
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'first_name_ar' => $voter['first_name_ar'],
                'middle_name_ar' => $voter['middle_name_ar'],
                'last_name_ar' => $voter['last_name_ar'],
                'first_name_en' => $voter['first_name_en'],
                'middle_name_en' => $voter['middle_name_en'],
                'last_name_en' => $voter['last_name_en'],
                'dob' => $voter['dob'],
                'gender' => $voter['gender'],
                'religion_community' => $voter['religion_community'],
                'domicile_district_id' => $district->district_id,
                'phone' => '+961' . rand(70000000, 79999999),
                'disability' => false,
                'preferred_lang' => ['ar', 'en'][array_rand(['ar', 'en'])],
                'details' => null,
            ]);
        }

        // Create 1500+ additional realistic voters
        for ($i = 0; $i < 1500; $i++) {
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
            $lidx = array_rand($lastNamesEn);
            $district = $districts[array_rand($districts->toArray())];
            
            $birthYear = rand(1960, 2003); // Must be 18+ by 2021
            
            DB::table('voter')->insert([
                'voter_id' => (string) Str::uuid(),
                'national_id' => sprintf('%d', rand(10000000, 99999999)),
                'first_name_ar' => $firstNameAr,
                'middle_name_ar' => $middleNamesAr[$midx],
                'last_name_ar' => $lastNamesAr[$lidx],
                'first_name_en' => $firstNameEn,
                'middle_name_en' => $middleNamesEn[$midx],
                'last_name_en' => $lastNamesEn[$lidx],
                'dob' => sprintf('%d-%02d-%02d', $birthYear, rand(1, 12), rand(1, 28)),
                'gender' => $gender,
                'religion_community' => $communities[array_rand($communities)],
                'domicile_district_id' => $district->district_id,
                'phone' => '+961' . rand(70000000, 79999999),
                'disability' => rand(1, 20) === 1, // 5% have disability
                'preferred_lang' => ['ar', 'en', 'fr'][array_rand(['ar', 'en', 'fr'])],
                'details' => rand(1, 5) === 1 ? 'Additional voter information' : null,
            ]);
        }

        $this->command->info('Voters seeded successfully with realistic Lebanese names!');
    }
}
