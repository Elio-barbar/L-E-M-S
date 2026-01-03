<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CandidateSeeder extends Seeder
{
    public function run(): void
    {
        // Real Lebanese political candidates with accurate data
        $realCandidates = [
            [
                'national_id' => '10123456',
                'first_name_en' => 'Gebran', 'middle_name_en' => 'Gerge', 'last_name_en' => 'Bassil',
                'first_name_ar' => 'جبران', 'middle_name_ar' => 'جرج', 'last_name_ar' => 'باسيل',
                'dob' => '1970-06-21', 'gender' => 'M', 'religion_community' => 'Maronite',
                'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/3/3b/Gebran_Bassil_2019-01-28.jpg',
                'education' => 'Bachelor of Civil Engineering - American University of Beirut',
                'contact_email' => 'gebran.bassil@fpm.org.lb', 'phone' => '+96170111001',
                'website' => 'https://www.gebranbassil.com', 'status' => 'Approved'
            ],
            [
                'national_id' => '10123457',
                'first_name_en' => 'Ghassan', 'middle_name_en' => 'Toufic', 'last_name_en' => 'Hasbani',
                'first_name_ar' => 'غسان', 'middle_name_ar' => 'توفيق', 'last_name_ar' => 'حاصباني',
                'dob' => '1972-08-28', 'gender' => 'M', 'religion_community' => 'Greek Orthodox',
                'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/4c/Ghassan_Hasbani.jpg/800px-Ghassan_Hasbani.jpg',
                'education' => 'MBA - INSEAD', 'contact_email' => 'ghassan.hasbani@lf.com',
                'phone' => '+96170111002', 'website' => 'https://www.ghassanhasbani.com', 'status' => 'Approved'
            ],
            [
                'national_id' => '10123458',
                'first_name_en' => 'Nadim', 'middle_name_en' => 'Bachir', 'last_name_en' => 'Gemayel',
                'first_name_ar' => 'نديم', 'middle_name_ar' => 'بشير', 'last_name_ar' => 'الجميّل',
                'dob' => '1982-05-01', 'gender' => 'M', 'religion_community' => 'Maronite',
                'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/31/Nadim-Gemayel-cropped.jpg/800px-Nadim-Gemayel-cropped.jpg',
                'education' => 'Bachelor of Business Administration - Lebanese American University',
                'contact_email' => 'nadim.gemayel@kataeb.org', 'phone' => '+96170111003',
                'website' => 'https://www.nadimgemayel.com', 'status' => 'Approved'
            ],
            [
                'national_id' => '10123459',
                'first_name_en' => 'Nicolas', 'middle_name_en' => 'Ghassan', 'last_name_en' => 'Sehnaoui',
                'first_name_ar' => 'نقولا', 'middle_name_ar' => 'غسان', 'last_name_ar' => 'صحناوي',
                'dob' => '1967-04-23', 'gender' => 'M', 'religion_community' => 'Greek Catholic',
                'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/05/Nicolas_Sehnaoui_crop.jpg/800px-Nicolas_Sehnaoui_crop.jpg',
                'education' => 'Master of Business Administration', 'contact_email' => 'nicolas.sehnaoui@gmail.com',
                'phone' => '+96170111004', 'website' => 'https://www.nicolassehnaoui.com', 'status' => 'Approved'
            ],
            [
                'national_id' => '10123460',
                'first_name_en' => 'Paula', 'middle_name_en' => 'Fouad', 'last_name_en' => 'Yacoubian',
                'first_name_ar' => 'بولا', 'middle_name_ar' => 'فؤاد', 'last_name_ar' => 'يعقوبيان',
                'dob' => '1976-04-04', 'gender' => 'F', 'religion_community' => 'Armenian Orthodox',
                'photo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c6/Paula-yacoubian-cropped.jpg/800px-Paula-yacoubian-cropped.jpg',
                'education' => 'Bachelor of Political Science', 'contact_email' => 'paula.yacoubian@gmail.com',
                'phone' => '+96170111005', 'website' => 'https://www.paulayacoubian.com', 'status' => 'Approved'
            ],
            [
                'national_id' => '10123461',
                'first_name_en' => 'Jean', 'middle_name_en' => 'Michel', 'last_name_en' => 'Talouzian',
                'first_name_ar' => 'جان', 'middle_name_ar' => 'ميشال', 'last_name_ar' => 'طالوزيان',
                'dob' => '1968-10-10', 'gender' => 'M', 'religion_community' => 'Armenian Catholic',
                'photo_url' => 'https://www.agbu.org/images/sized/images/uploads/general/AGBU_MP_Jean_Talouzian-780x520.jpg',
                'education' => 'Bachelor of Law', 'contact_email' => 'jean.talouzian@parliament.gov.lb',
                'phone' => '+96170111006', 'website' => null, 'status' => 'Approved'
            ],
            [
                'national_id' => '10123462',
                'first_name_en' => 'Cynthia', 'middle_name_en' => 'Michel', 'last_name_en' => 'Zarazir',
                'first_name_ar' => 'سينتيا', 'middle_name_ar' => 'ميشال', 'last_name_ar' => 'زرازير',
                'dob' => '1980-01-01', 'gender' => 'F', 'religion_community' => 'Minorities (Syriac)',
                'photo_url' => 'https://today.lorientlejour.com/wp-content/uploads/2022/05/synthia-zarazir.jpg',
                'education' => 'Master of International Relations', 'contact_email' => 'cynthia.zarazir@taqqadom.com',
                'phone' => '+96170111007', 'website' => 'https://www.cynthiazazarir.com', 'status' => 'Approved'
            ],
        ];

        // Additional realistic Lebanese names for more candidates
        $additionalCandidates = [
            ['first_name_en' => 'Samir', 'middle_name_en' => 'Antoine', 'last_name_en' => 'Geagea',
             'first_name_ar' => 'سمير', 'middle_name_ar' => 'أنطوان', 'last_name_ar' => 'جعجع',
             'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Walid', 'middle_name_en' => 'Kamal', 'last_name_en' => 'Jumblatt',
             'first_name_ar' => 'وليد', 'middle_name_ar' => 'كمال', 'last_name_ar' => 'جنبلاط',
             'gender' => 'M', 'religion_community' => 'Druze'],
            ['first_name_en' => 'Nabih', 'middle_name_en' => 'Mustafa', 'last_name_en' => 'Berri',
             'first_name_ar' => 'نبيه', 'middle_name_ar' => 'مصطفى', 'last_name_ar' => 'بري',
             'gender' => 'M', 'religion_community' => 'Shia'],
            ['first_name_en' => 'Suleiman', 'middle_name_en' => 'Tony', 'last_name_en' => 'Frangieh',
             'first_name_ar' => 'سليمان', 'middle_name_ar' => 'طوني', 'last_name_ar' => 'فرنجية',
             'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Rola', 'middle_name_en' => 'Michel', 'last_name_en' => 'Tabsh',
             'first_name_ar' => 'رولا', 'middle_name_ar' => 'ميشال', 'last_name_ar' => 'طبش',
             'gender' => 'F', 'religion_community' => 'Greek Orthodox'],
            ['first_name_en' => 'Salim', 'middle_name_en' => 'Elias', 'last_name_en' => 'Aoun',
             'first_name_ar' => 'سليم', 'middle_name_ar' => 'الياس', 'last_name_ar' => 'عون',
             'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Rima', 'middle_name_en' => 'Joseph', 'last_name_en' => 'Karaki',
             'first_name_ar' => 'ريما', 'middle_name_ar' => 'يوسف', 'last_name_ar' => 'كركي',
             'gender' => 'F', 'religion_community' => 'Shia'],
            ['first_name_en' => 'Marwan', 'middle_name_en' => 'Samir', 'last_name_en' => 'Hamadeh',
             'first_name_ar' => 'مروان', 'middle_name_ar' => 'سمير', 'last_name_ar' => 'حمادة',
             'gender' => 'M', 'religion_community' => 'Sunni'],
            ['first_name_en' => 'Bilal', 'middle_name_en' => 'Ahmad', 'last_name_en' => 'Abdallah',
             'first_name_ar' => 'بلال', 'middle_name_ar' => 'أحمد', 'last_name_ar' => 'عبدالله',
             'gender' => 'M', 'religion_community' => 'Sunni'],
            ['first_name_en' => 'Sami', 'middle_name_en' => 'Georges', 'last_name_en' => 'Gemayel',
             'first_name_ar' => 'سامي', 'middle_name_ar' => 'جورج', 'last_name_ar' => 'الجميل',
             'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Nada', 'middle_name_en' => 'Bassam', 'last_name_en' => 'Bustani',
             'first_name_ar' => 'ندى', 'middle_name_ar' => 'بسام', 'last_name_ar' => 'البستاني',
             'gender' => 'F', 'religion_community' => 'Greek Catholic'],
            ['first_name_en' => 'Ibrahim', 'middle_name_en' => 'Ali', 'last_name_en' => 'Kanaan',
             'first_name_ar' => 'إبراهيم', 'middle_name_ar' => 'علي', 'last_name_ar' => 'كنعان',
             'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Sethrida', 'middle_name_en' => 'Toni', 'last_name_en' => 'Geagea',
             'first_name_ar' => 'سيتريدا', 'middle_name_ar' => 'طوني', 'last_name_ar' => 'جعجع',
             'gender' => 'F', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Alain', 'middle_name_en' => 'Pierre', 'last_name_en' => 'Aoun',
             'first_name_ar' => 'آلان', 'middle_name_ar' => 'بيار', 'last_name_ar' => 'عون',
             'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Edgar', 'middle_name_en' => 'Sami', 'last_name_en' => 'Traboulsi',
             'first_name_ar' => 'إدغار', 'middle_name_ar' => 'سامي', 'last_name_ar' => 'طرابلسي',
             'gender' => 'M', 'religion_community' => 'Greek Orthodox'],
            ['first_name_en' => 'Tarek', 'middle_name_en' => 'Walid', 'last_name_en' => 'Merhebi',
             'first_name_ar' => 'طارق', 'middle_name_ar' => 'وليد', 'last_name_ar' => 'مرعبي',
             'gender' => 'M', 'religion_community' => 'Sunni'],
            ['first_name_en' => 'Dima', 'middle_name_en' => 'Kamal', 'last_name_en' => 'Jamali',
             'first_name_ar' => 'ديما', 'middle_name_ar' => 'كمال', 'last_name_ar' => 'جمالي',
             'gender' => 'F', 'religion_community' => 'Sunni'],
            ['first_name_en' => 'Fadi', 'middle_name_en' => 'Elie', 'last_name_en' => 'Karam',
             'first_name_ar' => 'فادي', 'middle_name_ar' => 'إيلي', 'last_name_ar' => 'كرم',
             'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Inaya', 'middle_name_en' => 'Hassan', 'last_name_en' => 'Ezzeddine',
             'first_name_ar' => 'عناية', 'middle_name_ar' => 'حسن', 'last_name_ar' => 'عز الدين',
             'gender' => 'F', 'religion_community' => 'Shia'],
            ['first_name_en' => 'Jamil', 'middle_name_en' => 'Farid', 'last_name_en' => 'Sayyed',
             'first_name_ar' => 'جميل', 'middle_name_ar' => 'فريد', 'last_name_ar' => 'السيد',
             'gender' => 'M', 'religion_community' => 'Shia'],
            ['first_name_en' => 'Layla', 'middle_name_en' => 'Samir', 'last_name_en' => 'Osseiran',
             'first_name_ar' => 'ليلى', 'middle_name_ar' => 'سمير', 'last_name_ar' => 'عسيران',
             'gender' => 'F', 'religion_community' => 'Shia'],
            ['first_name_en' => 'Mark', 'middle_name_en' => 'Daou', 'last_name_en' => 'Daou',
             'first_name_ar' => 'مارك', 'middle_name_ar' => 'ضو', 'last_name_ar' => 'ضو',
             'gender' => 'M', 'religion_community' => 'Maronite'],
            ['first_name_en' => 'Hagop', 'middle_name_en' => 'Levon', 'last_name_en' => 'Pakradounian',
             'first_name_ar' => 'هاكوب', 'middle_name_ar' => 'ليفون', 'last_name_ar' => 'باقرادونيان',
             'gender' => 'M', 'religion_community' => 'Armenian Orthodox'],
        ];

        $educations = [
            'Bachelor of Law - Lebanese University',
            'Master of Business Administration - American University of Beirut',
            'PhD in Political Science - La Sorbonne',
            'Bachelor of Engineering - Saint Joseph University',
            'Master of Public Administration - Harvard Kennedy School',
            'Doctor of Medicine - Lebanese American University',
            'Bachelor of Economics - Lebanese University',
            'Master of International Relations - Georgetown University'
        ];

        // Insert real candidates
        foreach ($realCandidates as $candidate) {
            $exists = DB::table('candidate')->where('national_id', $candidate['national_id'])->exists();

            if (!$exists) {
                DB::table('candidate')->insert([
                    'candidate_id' => (string) Str::uuid(),
                    'national_id' => $candidate['national_id'],
                    'first_name_ar' => $candidate['first_name_ar'],
                    'middle_name_ar' => $candidate['middle_name_ar'],
                    'last_name_ar' => $candidate['last_name_ar'],
                    'first_name_en' => $candidate['first_name_en'],
                    'middle_name_en' => $candidate['middle_name_en'],
                    'last_name_en' => $candidate['last_name_en'],
                    'dob' => $candidate['dob'],
                    'gender' => $candidate['gender'],
                    'religion_community' => $candidate['religion_community'],
                    'photo_url' => $candidate['photo_url'],
                    'education' => $candidate['education'],
                    'contact_email' => $candidate['contact_email'],
                    'phone' => $candidate['phone'],
                    'website' => $candidate['website'],
                    'status' => $candidate['status'],
                ]);
            }
        }

        // Insert additional realistic candidates
        foreach ($additionalCandidates as $i => $candidate) {
            $nationalId = sprintf('%d', 10200000 + $i);
            $exists = DB::table('candidate')->where('national_id', $nationalId)->exists();

            if (!$exists) {
                DB::table('candidate')->insert([
                    'candidate_id' => (string) Str::uuid(),
                    'national_id' => $nationalId,
                    'first_name_ar' => $candidate['first_name_ar'],
                    'middle_name_ar' => $candidate['middle_name_ar'],
                    'last_name_ar' => $candidate['last_name_ar'],
                    'first_name_en' => $candidate['first_name_en'],
                    'middle_name_en' => $candidate['middle_name_en'],
                    'last_name_en' => $candidate['last_name_en'],
                    'dob' => sprintf('%d-%02d-%02d', rand(1965, 1990), rand(1, 12), rand(1, 28)),
                    'gender' => $candidate['gender'],
                    'religion_community' => $candidate['religion_community'],
                    'photo_url' => 'https://via.placeholder.com/400x500?text=' . urlencode($candidate['first_name_en'] . '+' . $candidate['last_name_en']),
                    'education' => $educations[array_rand($educations)],
                    'contact_email' => strtolower($candidate['first_name_en'] . '.' . $candidate['last_name_en']) . '@parliament.gov.lb',
                    'phone' => '+961' . rand(70000000, 79999999),
                    'website' => rand(1, 3) === 1 ? 'https://www.' . strtolower($candidate['first_name_en'] . $candidate['last_name_en']) . '.com' : null,
                    'status' => 'Approved', // Force Approved for seeding lists
                ]);
            }
        }

        // Generate 300 more generic candidates for full coverage
        $firstNamesEn = ['Joseph', 'George', 'Tony', 'Elias', 'Charbel', 'Ali', 'Mohammad', 'Hassan', 'Omar', 'Khaled', 'Fadi', 'Ziad', 'Rami', 'Jad', 'Wissam'];
        $lastNamesEn = ['Khoury', 'Haddad', 'Ghanem', 'Karam', 'Nassar', 'Saad', 'Hariri', 'Berri', 'Jumblatt', 'Frangieh', 'Aoun', 'Geagea', 'Gemayel', 'Arslan', 'Wahhab'];
        $communities = ['Maronite', 'Greek Orthodox', 'Greek Catholic', 'Sunni', 'Shia', 'Druze', 'Alawite', 'Armenian Orthodox', 'Armenian Catholic', 'Minorities'];

        for ($i = 0; $i < 300; $i++) {
            $fName = $firstNamesEn[array_rand($firstNamesEn)];
            $lName = $lastNamesEn[array_rand($lastNamesEn)];
            
            DB::table('candidate')->insert([
                'candidate_id' => (string) Str::uuid(),
                'national_id' => sprintf('%d', 10300000 + $i),
                'first_name_ar' => 'المرشح', // Placeholder AR
                'middle_name_ar' => 'بن',
                'last_name_ar' => 'فلان',
                'first_name_en' => $fName,
                'middle_name_en' => 'Generic',
                'last_name_en' => $lName,
                'dob' => sprintf('%d-%02d-%02d', rand(1960, 1995), rand(1, 12), rand(1, 28)),
                'gender' => rand(0, 1) ? 'M' : 'F',
                'religion_community' => $communities[array_rand($communities)],
                'photo_url' => 'https://via.placeholder.com/400x500?text=' . urlencode($fName . '+' . $lName),
                'education' => $educations[array_rand($educations)],
                'contact_email' => strtolower($fName . '.' . $lName . $i) . '@campaign.lb',
                'phone' => '+961' . rand(70000000, 79999999),
                'website' => null,
                'status' => 'Approved',
            ]);
        }

        $this->command->info('Candidates seeded successfully with realistic Lebanese names!');
    }
}
