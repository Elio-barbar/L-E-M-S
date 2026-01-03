<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Governorate;
use App\Models\ElectoralZone;
use App\Models\District; 
use App\Models\City;
use App\Models\PollingCenter;
use App\Models\PollingStation;
use App\Models\ListEntity;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Voter;
use App\Models\ZoneDistrict;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class NorthLebanonSeeder extends Seeder
{
    public function run()
    {
        // Disable activity logging to prevent morph map errors if not fully configured
        if (function_exists('activity')) {
            activity()->disableLogging();
        }

        $this->command->info('🌲 Seeding North Lebanon Data...');

        // Ensure an election exists
        $election = $this->updateOrCreateWithUuid(Election::class, 
            ['name' => 'Parliamentary Elections 2022'],
            [
                'code' => 'PE2022',
                'type' => 'Parliamentary',
                'election_date' => '2022-05-15',
                'start_time' => '07:00:00',
                'end_time' => '19:00:00',
                'status' => 'Planned'
            ],
            'election_id'
        );

        // Ensure a dummy agent exists for lists
        $agent = $this->updateOrCreateWithUuid(Voter::class,
            ['national_id' => '999999999999'],
            [
                'first_name_en' => 'Agent',
                'last_name_en' => 'Smith',
                'first_name_ar' => 'عميل',
                'last_name_ar' => 'سميث',
                'middle_name_en' => 'John',
                'middle_name_ar' => 'جون',
                'dob' => '1980-01-01',
                'gender' => 'M',
                'religion_community' => 'Sunni',
            ],
            'voter_id'
        );

        // 1. Governorates
        $govAkkar = $this->updateOrCreateWithUuid(Governorate::class,
            ['name_en' => 'Akkar'],
            ['name_ar' => 'عكار', 'code' => 'AKK'],
            'gov_id'
        );

        $govNorth = $this->updateOrCreateWithUuid(Governorate::class,
            ['name_en' => 'North Lebanon'],
            ['name_ar' => 'لبنان الشمالي', 'code' => 'NOR'],
            'gov_id'
        );

        // 2. Zones & Districts
        
        // --- North I (Akkar) ---
        $zoneAkk1 = $this->updateOrCreateWithUuid(ElectoralZone::class,
            ['code' => 'AKK1'],
            [
                'name_en' => 'North I (Akkar)',
                'name_ar' => 'الشمال الأولى (عكار)',
                'seats_total' => 7,
                'diaspora_allowed' => true
            ],
            'zone_id'
        );

        $distAkkar = $this->updateOrCreateWithUuid(District::class,
            ['name_en' => 'Akkar'],
            [
                'gov_id' => $govAkkar->gov_id,
                'name_ar' => 'عكار',
                'code' => 'AKK-DST'
            ],
            'district_id'
        );

        // Link Zone-District
        ZoneDistrict::firstOrCreate([
            'zone_id' => $zoneAkk1->zone_id,
            'district_id' => $distAkkar->district_id
        ]);

        // Cities for Akkar
        $citiesAkkar = [
            ['name_en' => 'Halba', 'name_ar' => 'حلبا'],
            ['name_en' => 'Al-Qobayat', 'name_ar' => 'القبيات'],
            ['name_en' => 'Bebnine', 'name_ar' => 'ببنين'],
            ['name_en' => 'Fneideq', 'name_ar' => 'فنيدق'],
            ['name_en' => 'Berqayel', 'name_ar' => 'برقايل'],
            ['name_en' => 'Rahbeh', 'name_ar' => 'رحبة'],
            ['name_en' => 'Meshmesh', 'name_ar' => 'مشمش'],
            ['name_en' => 'Wadi Khaled', 'name_ar' => 'وادي خالد'],
            ['name_en' => 'Bireh', 'name_ar' => 'البيرة'],
        ];

        foreach ($citiesAkkar as $cityData) {
            $this->updateOrCreateWithUuid(City::class,
                ['name_en' => $cityData['name_en'], 'district_id' => $distAkkar->district_id],
                ['name_ar' => $cityData['name_ar']],
                'city_id'
            );
        }

        // Polling Centers for Akkar
        $centersAkkar = [
            [
                'name_en' => 'Halba Public Secondary School',
                'name_ar' => 'ثانوية حلبا الرسمية',
                'city' => 'Halba',
                'stations' => [
                    ['no' => 1, 'code' => 'AKK-HLB-01-M', 'cap' => 450, 'acc' => true],
                    ['no' => 2, 'code' => 'AKK-HLB-02-F', 'cap' => 450, 'acc' => true],
                    ['no' => 3, 'code' => 'AKK-HLB-03-M', 'cap' => 400, 'acc' => false],
                    ['no' => 4, 'code' => 'AKK-HLB-04-F', 'cap' => 400, 'acc' => false],
                ]
            ],
            [
                'name_en' => 'Bebnine Public School for Boys',
                'name_ar' => 'مدرسة ببنين الرسمية للصبيان',
                'city' => 'Bebnine',
                'stations' => [['no' => 1, 'code' => 'AKK-BEB-01', 'cap' => 500, 'acc' => true]]
            ],
            [
                'name_en' => 'Qobayat Public High School',
                'name_ar' => 'ثانوية القبيات الرسمية',
                'city' => 'Al-Qobayat',
                'stations' => [['no' => 1, 'code' => 'AKK-QOB-01', 'cap' => 500, 'acc' => true]]
            ],
             [
                'name_en' => 'Wadi Khaled Public School',
                'name_ar' => 'مدرسة وادي خالد الرسمية',
                'city' => 'Wadi Khaled',
                'stations' => [['no' => 1, 'code' => 'AKK-WAD-01', 'cap' => 500, 'acc' => true]]
            ],
        ];

        $this->seedCenters($distAkkar, $centersAkkar);

        // Lists for Akkar
        $this->seedList($election, $zoneAkk1, $agent, 'Akkar First', 'عكار أولاً', 'Blue', [
            ['name_en' => 'Walid Baarini', 'sect' => 'Sunni'],
            ['name_en' => 'Mohammad Sleiman', 'sect' => 'Sunni'],
            ['name_en' => 'Sajih Attieh', 'sect' => 'Greek Orthodox'],
            ['name_en' => 'Ahmad Rustom', 'sect' => 'Alawite'],
        ]);

        $this->seedList($election, $zoneAkk1, $agent, 'Akkar', 'عكار', 'Orange', [
            ['name_en' => 'Jimmy Jabbour', 'sect' => 'Maronite'],
            ['name_en' => 'Assaad Dergham', 'sect' => 'Greek Orthodox'],
        ]);

        $this->seedList($election, $zoneAkk1, $agent, 'Akkar Al-Taghyeer', 'عكار التغيير', 'Red', []);


        // --- North II (Tripoli - Minieh - Danniyeh) ---
        $zoneNor2 = $this->updateOrCreateWithUuid(ElectoralZone::class,
            ['code' => 'NOR2'],
            [
                'name_en' => 'North II (Tripoli - Minieh - Danniyeh)',
                'name_ar' => 'الشمال الثانية (طرابلس - المنية - الضنية)',
                'seats_total' => 11,
                'diaspora_allowed' => true
            ],
            'zone_id'
        );

        $distTripoli = $this->updateOrCreateWithUuid(District::class,
            ['name_en' => 'Tripoli'],
            ['gov_id' => $govNorth->gov_id, 'name_ar' => 'طرابلس', 'code' => 'TRI'],
            'district_id'
        );
        $distMinieh = $this->updateOrCreateWithUuid(District::class,
            ['name_en' => 'Minieh-Danniyeh'],
            ['gov_id' => $govNorth->gov_id, 'name_ar' => 'المنية - الضنية', 'code' => 'MIN'],
            'district_id'
        );

        ZoneDistrict::firstOrCreate(['zone_id' => $zoneNor2->zone_id, 'district_id' => $distTripoli->district_id]);
        ZoneDistrict::firstOrCreate(['zone_id' => $zoneNor2->zone_id, 'district_id' => $distMinieh->district_id]);

        // Cities North II
        $citiesNor2 = [
            ['name_en' => 'Tripoli', 'name_ar' => 'طرابلس', 'dist' => $distTripoli],
            ['name_en' => 'El Mina', 'name_ar' => 'الميناء', 'dist' => $distTripoli],
            ['name_en' => 'Qalamoun', 'name_ar' => 'القلمون', 'dist' => $distTripoli],
            ['name_en' => 'Beddawi', 'name_ar' => 'البداوي', 'dist' => $distTripoli],
            ['name_en' => 'Minieh', 'name_ar' => 'المنية', 'dist' => $distMinieh],
            ['name_en' => 'Sir El Danniyeh', 'name_ar' => 'سير الضنية', 'dist' => $distMinieh],
            ['name_en' => 'Bakhoun', 'name_ar' => 'بخون', 'dist' => $distMinieh],
            ['name_en' => 'Deir Ammar', 'name_ar' => 'دير عمار', 'dist' => $distMinieh],
            ['name_en' => 'Sfireh', 'name_ar' => 'السفيرة', 'dist' => $distMinieh],
        ];

        foreach ($citiesNor2 as $cityData) {
            $this->updateOrCreateWithUuid(City::class,
                ['name_en' => $cityData['name_en'], 'district_id' => $cityData['dist']->district_id],
                ['name_ar' => $cityData['name_ar']],
                'city_id'
            );
        }

        // Centers North II
        $centersTripoli = [
            [
                'name_en' => 'George Sarraf Public Secondary School',
                'name_ar' => 'ثانوية جورج صراف الرسمية',
                'city' => 'Tripoli',
                'stations' => [
                    ['no' => 1, 'code' => 'TRI-GS-01-M', 'cap' => 600, 'acc' => true],
                    ['no' => 2, 'code' => 'TRI-GS-02-M', 'cap' => 600, 'acc' => true],
                    ['no' => 3, 'code' => 'TRI-GS-03-F', 'cap' => 600, 'acc' => true],
                    ['no' => 4, 'code' => 'TRI-GS-04-F', 'cap' => 600, 'acc' => true],
                ]
            ],
            [
                'name_en' => 'Al-Fadila Public School for Girls',
                'name_ar' => 'مدرسة الفضيلة الرسمية للبنات',
                'city' => 'Tripoli',
                'stations' => [['no' => 1, 'code' => 'TRI-FAD-01', 'cap' => 500, 'acc' => true]]
            ],
            [
                'name_en' => 'Tripoli Official Mixed School',
                'name_ar' => 'مدرسة طرابلس الرسمية المختلطة',
                'city' => 'Tripoli',
                'stations' => [['no' => 1, 'code' => 'TRI-MIX-01', 'cap' => 500, 'acc' => true]]
            ]
        ];
        $this->seedCenters($distTripoli, $centersTripoli);

        // Lists North II
        $this->seedList($election, $zoneNor2, $agent, 'Inqaz Watan', 'إنقاذ وطن', 'Grey', [
            ['name_en' => 'Ashraf Rifi', 'sect' => 'Sunni'],
            ['name_en' => 'Elias Khoury', 'sect' => 'Maronite'],
        ]);
        $this->seedList($election, $zoneNor2, $agent, 'Al-Irada Wal Chaab', 'الإرادة والشعب', 'Purple', [
            ['name_en' => 'Faisal Karami', 'sect' => 'Sunni'],
            ['name_en' => 'Taha Naji', 'sect' => 'Sunni'],
        ]);
        $this->seedList($election, $zoneNor2, $agent, 'Lebanon Ours', 'لبنان لنا', 'Blue', [
            ['name_en' => 'Abdel Karim Kabbara', 'sect' => 'Sunni'],
        ]);
        $this->seedList($election, $zoneNor2, $agent, 'The People\'s Will', 'إرادة الناس', 'Red', [
            ['name_en' => 'Jihad Al-Samad', 'sect' => 'Sunni'],
        ]);


        // --- North III (The Christian North) ---
        $zoneNor3 = $this->updateOrCreateWithUuid(ElectoralZone::class,
            ['code' => 'NOR3'],
            [
                'name_en' => 'North III (Batroun - Koura - Zgharta - Bcharre)',
                'name_ar' => 'الشمال الثالثة (البترون - الكورة - زغرتا - بشري)',
                'seats_total' => 10,
                'diaspora_allowed' => true
            ],
            'zone_id'
        );

        $distBatroun = $this->updateOrCreateWithUuid(District::class, ['name_en' => 'Batroun'], ['gov_id' => $govNorth->gov_id, 'name_ar' => 'البترون', 'code' => 'BAT'], 'district_id');
        $distKoura = $this->updateOrCreateWithUuid(District::class, ['name_en' => 'Koura'], ['gov_id' => $govNorth->gov_id, 'name_ar' => 'الكورة', 'code' => 'KOU'], 'district_id');
        $distZgharta = $this->updateOrCreateWithUuid(District::class, ['name_en' => 'Zgharta'], ['gov_id' => $govNorth->gov_id, 'name_ar' => 'زغرتا', 'code' => 'ZGH'], 'district_id');
        $distBcharre = $this->updateOrCreateWithUuid(District::class, ['name_en' => 'Bcharre'], ['gov_id' => $govNorth->gov_id, 'name_ar' => 'بشري', 'code' => 'BCH'], 'district_id');

        ZoneDistrict::firstOrCreate(['zone_id' => $zoneNor3->zone_id, 'district_id' => $distBatroun->district_id]);
        ZoneDistrict::firstOrCreate(['zone_id' => $zoneNor3->zone_id, 'district_id' => $distKoura->district_id]);
        ZoneDistrict::firstOrCreate(['zone_id' => $zoneNor3->zone_id, 'district_id' => $distZgharta->district_id]);
        ZoneDistrict::firstOrCreate(['zone_id' => $zoneNor3->zone_id, 'district_id' => $distBcharre->district_id]);

        // Cities North III
        $citiesNor3 = [
            ['name_en' => 'Batroun', 'name_ar' => 'البترون', 'dist' => $distBatroun],
            ['name_en' => 'Tannourine', 'name_ar' => 'تنورين', 'dist' => $distBatroun],
            ['name_en' => 'Chekka', 'name_ar' => 'شكا', 'dist' => $distBatroun],
            ['name_en' => 'Amioun', 'name_ar' => 'أميون', 'dist' => $distKoura],
            ['name_en' => 'Kousba', 'name_ar' => 'كوسبا', 'dist' => $distKoura],
            ['name_en' => 'Deddeh', 'name_ar' => 'دده', 'dist' => $distKoura],
            ['name_en' => 'Zgharta', 'name_ar' => 'زغرتا', 'dist' => $distZgharta],
            ['name_en' => 'Ehden', 'name_ar' => 'إهدن', 'dist' => $distZgharta],
            ['name_en' => 'Mejdlaya', 'name_ar' => 'مجدليا', 'dist' => $distZgharta],
            ['name_en' => 'Bcharre', 'name_ar' => 'بشري', 'dist' => $distBcharre],
            ['name_en' => 'Hasroun', 'name_ar' => 'حصرون', 'dist' => $distBcharre],
            ['name_en' => 'The Cedars', 'name_ar' => 'الأرز', 'dist' => $distBcharre],
        ];

        foreach ($citiesNor3 as $cityData) {
            $this->updateOrCreateWithUuid(City::class,
                ['name_en' => $cityData['name_en'], 'district_id' => $cityData['dist']->district_id],
                ['name_ar' => $cityData['name_ar']],
                'city_id'
            );
        }

        // Centers North III
        $centersZgharta = [
            [
                'name_en' => 'Tony Frangieh Public School',
                'name_ar' => 'مدرسة طوني فرنجية الرسمية',
                'city' => 'Zgharta',
                'stations' => [
                    ['no' => 1, 'code' => 'ZGH-TF-01-MX', 'cap' => 500, 'acc' => true],
                    ['no' => 2, 'code' => 'ZGH-TF-02-MX', 'cap' => 500, 'acc' => false],
                ]
            ],
            [
                'name_en' => 'Ehden Public Secondary School',
                'name_ar' => 'ثانوية إهدن الرسمية',
                'city' => 'Ehden',
                'stations' => [['no' => 1, 'code' => 'ZGH-EHD-01', 'cap' => 500, 'acc' => true]]
            ]
        ];
        $this->seedCenters($distZgharta, $centersZgharta);

        $centersBatroun = [
            [
                'name_en' => 'Batroun Official High School',
                'name_ar' => 'ثانوية البترون الرسمية',
                'city' => 'Batroun',
                'stations' => [['no' => 1, 'code' => 'BAT-HS-01', 'cap' => 500, 'acc' => true]]
            ]
        ];
        $this->seedCenters($distBatroun, $centersBatroun);

        $centersKoura = [
            [
                'name_en' => 'Amioun Public High School',
                'name_ar' => 'ثانوية أميون الرسمية',
                'city' => 'Amioun',
                'stations' => [['no' => 1, 'code' => 'KOU-AM-01', 'cap' => 500, 'acc' => true]]
            ]
        ];
        $this->seedCenters($distKoura, $centersKoura);

        $centersBcharre = [
            [
                'name_en' => 'Gebran Khalil Gebran School',
                'name_ar' => 'مدرسة جبران خليل جبران',
                'city' => 'Bcharre',
                'stations' => [['no' => 1, 'code' => 'BCH-GKG-01', 'cap' => 500, 'acc' => true]]
            ]
        ];
        $this->seedCenters($distBcharre, $centersBcharre);

        // Lists North III
        $this->seedList($election, $zoneNor3, $agent, 'Wahdat al-Shamal', 'وحدة الشمال', 'Green', [
            ['name_en' => 'Tony Frangieh', 'sect' => 'Maronite'],
        ]);
        $this->seedList($election, $zoneNor3, $agent, 'Rah Nebqa Hawn', 'رح نبقى هون', 'Red', [
            ['name_en' => 'Sethrida Geagea', 'sect' => 'Maronite'],
            ['name_en' => 'Ghayath Yazbeck', 'sect' => 'Maronite'],
        ]);
        $this->seedList($election, $zoneNor3, $agent, 'Chamalanou', 'شمالنا', 'Orange', [
            ['name_en' => 'Gebran Bassil', 'sect' => 'Maronite'],
        ]);
        $this->seedList($election, $zoneNor3, $agent, 'Shamal al-Muwajaha', 'شمال المواجهة', 'Blue', [
            ['name_en' => 'Michel Moawad', 'sect' => 'Maronite'],
            ['name_en' => 'Adib Abdel Massih', 'sect' => 'Greek Orthodox'],
        ]);

    }

    private function updateOrCreateWithUuid($model, $match, $update, $idColumn)
    {
        $obj = $model::firstOrNew($match);
        if (!$obj->exists) {
            $obj->$idColumn = Str::uuid();
        }
        $obj->fill($update);
        $obj->save();
        return $obj;
    }

    private function seedCenters($district, $centersData)
    {
        foreach ($centersData as $centerData) {
            $center = $this->updateOrCreateWithUuid(PollingCenter::class,
                ['name' => $centerData['name_en'], 'district_id' => $district->district_id],
                [
                    'code' => Str::slug($centerData['name_en']),
                    'type' => 'Local',
                    'capacity' => 2000,
                    'address' => $centerData['city']
                ],
                'center_id'
            );

            foreach ($centerData['stations'] as $stationData) {
                $this->updateOrCreateWithUuid(PollingStation::class,
                    ['code' => $stationData['code']],
                    [
                        'center_id' => $center->center_id,
                        'station_no' => $stationData['no'],
                        'capacity' => $stationData['cap'],
                        'accessibility' => $stationData['acc']
                    ],
                    'station_id'
                );
            }
        }
    }

    private function seedList($election, $zone, $agent, $nameEn, $nameAr, $color, $candidatesData)
    {
        $list = $this->updateOrCreateWithUuid(ListEntity::class,
            ['name' => $nameEn, 'election_id' => $election->election_id],
            [
                'zone_id' => $zone->zone_id,
                'slogan' => $nameAr,
                'list_no' => rand(1, 100),
                'submitting_agent_voter_id' => $agent->voter_id,
                'approved' => true,
                'color' => $color
            ],
            'list_id'
        );

        foreach ($candidatesData as $candData) {
            $names = explode(' ', $candData['name_en']);
            $firstName = $names[0];
            $lastName = end($names);

            $candidate = $this->updateOrCreateWithUuid(Candidate::class,
                ['first_name_en' => $firstName, 'last_name_en' => $lastName],
                [
                    'national_id' => rand(100000000000, 999999999999),
                    'first_name_ar' => $firstName, // Placeholder
                    'last_name_ar' => $lastName, // Placeholder
                    'dob' => '1970-01-01',
                    'gender' => 'M',
                    'religion_community' => $candData['sect'],
                ],
                'candidate_id'
            );

            // Link candidate to list
            $exists = DB::table('list_candidate')
                ->where('list_id', $list->list_id)
                ->where('candidate_id', $candidate->candidate_id)
                ->exists();

            if (!$exists) {
                DB::table('list_candidate')->insert([
                    'list_candidate_id' => Str::uuid()->toString(),
                    'list_id' => $list->list_id,
                    'candidate_id' => $candidate->candidate_id,
                    'order_on_list' => 1,
                    'eligibility_checked' => true
                ]);
            }
        }
    }
}
