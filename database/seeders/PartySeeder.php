<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Party;
use App\Models\User;

class PartySeeder extends Seeder
{
    public function run(): void
    {
        // Create realistic Lebanese political parties with real data
        $parties = [
            [
                'name' => 'Free Patriotic Movement',
                'acronym' => 'FPM',
                'registration_no' => 'REG-0001',
                'founded_on' => '2005-08-18',
                'website' => 'https://www.fpm.org.lb',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/thumb/8/8c/Free_Patriotic_Movement.svg/1200px-Free_Patriotic_Movement.svg.png',
            ],
            [
                'name' => 'Lebanese Forces',
                'acronym' => 'LF',
                'registration_no' => 'REG-0002',
                'founded_on' => '1976-08-15',
                'website' => 'https://www.lebanese-forces.com',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/thumb/a/a2/Lebanese_Forces_logo.svg/1200px-Lebanese_Forces_logo.svg.png',
            ],
            [
                'name' => 'Kataeb Party',
                'acronym' => 'Kataeb',
                'registration_no' => 'REG-0003',
                'founded_on' => '1936-11-05',
                'website' => 'https://www.kataeb.org',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/e0/Kataeb_logo.svg/1200px-Kataeb_logo.svg.png',
            ],
            [
                'name' => 'Amal Movement',
                'acronym' => 'Amal',
                'registration_no' => 'REG-0004',
                'founded_on' => '1975-07-06',
                'website' => 'https://www.afwajamal.com',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c2/Amal_Movement_logo.svg/1200px-Amal_Movement_logo.svg.png',
            ],
            [
                'name' => 'Hezbollah',
                'acronym' => 'Hezbollah',
                'registration_no' => 'REG-0005',
                'founded_on' => '1985-02-16',
                'website' => null,
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/87/Flag_of_Hezbollah.svg/1200px-Flag_of_Hezbollah.svg.png',
            ],
            [
                'name' => 'Progressive Socialist Party',
                'acronym' => 'PSP',
                'registration_no' => 'REG-0006',
                'founded_on' => '1949-05-01',
                'website' => 'https://www.psp.org.lb',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/thumb/b/b3/Progressive_Socialist_Party_logo.svg/1200px-Progressive_Socialist_Party_logo.svg.png',
            ],
            [
                'name' => 'Taqqadom',
                'acronym' => 'Taqqadom',
                'registration_no' => 'REG-0007',
                'founded_on' => '2021-10-17',
                'website' => null,
                'logo_url' => 'https://pbs.twimg.com/profile_images/1498642220678602758/c2_9t6O2_400x400.jpg',
            ],
            [
                'name' => 'Marada Movement',
                'acronym' => 'Marada',
                'registration_no' => 'REG-0008',
                'founded_on' => '1967-01-01',
                'website' => 'https://www.marada.org',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/thumb/3/30/Marada_Movement_logo.svg/1200px-Marada_Movement_logo.svg.png',
            ],
            [
                'name' => 'Future Movement',
                'acronym' => 'FM',
                'registration_no' => 'REG-0009',
                'founded_on' => '2007-01-01',
                'website' => 'https://www.almustaqbal.org',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/9/9a/Future_Movement_logo.svg/1200px-Future_Movement_logo.svg.png',
            ],
            [
                'name' => 'National Bloc',
                'acronym' => 'NB',
                'registration_no' => 'REG-0010',
                'founded_on' => '2016-08-01',
                'website' => 'https://www.nationalbloc.org',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/thumb/8/80/National_Bloc_%28Lebanon%29_logo.svg/1200px-National_Bloc_%28Lebanon%29_logo.svg.png',
            ],
        ];

        $firstParty = null;
        foreach ($parties as $partyData) {
            $party = Party::firstOrCreate(
                ['name' => $partyData['name']],
                [
                    'party_id' => (string) Str::uuid(),
                    'acronym' => $partyData['acronym'],
                    'registration_no' => $partyData['registration_no'],
                    'founded_on' => $partyData['founded_on'] ?? null,
                    'website' => $partyData['website'] ?? null,
                    'logo_url' => $partyData['logo_url'] ?? null,
                ]
            );

            if (!$firstParty) {
                $firstParty = $party;
            }
        }

        // assign the seeded admin user to the first party if present
        $admin = User::where('email', 'admin@lems.test')->first();
        if ($admin && $firstParty) {
            // Assign PARTY_MANAGER role to admin via role_assignment table
            $partyManagerRole = DB::table('role')->where('code', 'PARTY_MANAGER')->first();
            
            if ($partyManagerRole) {
                DB::table('role_assignment')->updateOrInsert(
                    [
                        'user_id' => $admin->user_id,
                        'role_id' => $partyManagerRole->role_id
                    ],
                    [
                        'role_asg_id' => (string) Str::uuid(),
                        'start_ts' => now(),
                        'end_ts' => null
                    ]
                );
            }
            
            // Note: party_id field on user table may not exist in schema
            // If it does exist, uncomment the following lines:
            // $admin->party_id = $firstParty->party_id;
            // $admin->save();
        }

        $this->command->info('Political parties seeded successfully!');
    }
}
