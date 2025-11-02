<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Party;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PartySeeder extends Seeder
{
    public function run(): void
    {
        // create party roles and permissions
        Permission::firstOrCreate(['name' => 'manage-party-data']);

        $pm = Role::firstOrCreate(['name' => 'Party Manager']);
        $pd = Role::firstOrCreate(['name' => 'Party Delegate']);

        $pm->givePermissionTo('manage-party-data');

        // Create realistic Lebanese political parties
        $parties = [
            [
                'name' => 'Lebanese Forces',
                'acronym' => 'LF',
                'registration_no' => 'REG-0001',
                'founded_on' => '1976-08-15',
                'website' => 'https://www.lebanese-forces.com',
            ],
            [
                'name' => 'Free Patriotic Movement',
                'acronym' => 'FPM',
                'registration_no' => 'REG-0002',
                'founded_on' => '2005-08-18',
                'website' => 'https://www.tayyar.org',
            ],
            [
                'name' => 'Future Movement',
                'acronym' => 'FM',
                'registration_no' => 'REG-0003',
                'founded_on' => '2007-01-01',
                'website' => 'https://www.almustaqbal.org',
            ],
            [
                'name' => 'Hezbollah',
                'acronym' => 'HZB',
                'registration_no' => 'REG-0004',
                'founded_on' => '1985-02-16',
                'website' => 'https://www.moqawama.org',
            ],
            [
                'name' => 'Amal Movement',
                'acronym' => 'AMAL',
                'registration_no' => 'REG-0005',
                'founded_on' => '1975-07-18',
                'website' => 'https://www.amal-movement.com',
            ],
            [
                'name' => 'Progressive Socialist Party',
                'acronym' => 'PSP',
                'registration_no' => 'REG-0006',
                'founded_on' => '1949-05-01',
                'website' => 'https://www.psp.org.lb',
            ],
            [
                'name' => 'Kataeb Party',
                'acronym' => 'KTB',
                'registration_no' => 'REG-0007',
                'founded_on' => '1936-11-05',
                'website' => 'https://www.kataeb.org',
            ],
            [
                'name' => 'Marada Movement',
                'acronym' => 'MAR',
                'registration_no' => 'REG-0008',
                'founded_on' => '2006-11-20',
                'website' => 'https://www.marada.org',
            ],
            [
                'name' => 'National Bloc',
                'acronym' => 'NB',
                'registration_no' => 'REG-0009',
                'founded_on' => '1943-05-09',
                'website' => 'https://www.nationalbloc.org',
            ],
            [
                'name' => 'Lebanese Democratic Party',
                'acronym' => 'LDP',
                'registration_no' => 'REG-0010',
                'founded_on' => '2001-06-15',
                'website' => 'https://www.ldp-lb.org',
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
                ]
            );

            if (!$firstParty) {
                $firstParty = $party;
            }
        }

        // assign the seeded admin user to the first party if present
        $admin = User::where('email', 'admin@lems.test')->first();
        if ($admin && $firstParty) {
            $admin->assignRole($pm->name);
            $admin->party_id = $firstParty->party_id;
            $admin->save();
        }

        $this->command->info('Political parties seeded successfully!');
    }
}
