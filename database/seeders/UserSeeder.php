<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Seed the user table with split names.
     */
    public function run(): void
    {
        // Real users like the ones you provided
        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@election.gov.lb',
                'first_name_en' => 'System',
                'middle_name_en' => null,
                'last_name_en' => 'Admin',
                'first_name_ar' => 'مدير',
                'middle_name_ar' => null,
                'last_name_ar' => 'النظام',
                'phone' => '+96170000001',
                'status' => 'Active',
            ],
            [
                'username' => 'jp.nader',
                'email' => 'jp.nader@election.gov.lb',
                'first_name_en' => 'Jean-Pierre',
                'middle_name_en' => 'Georges',
                'last_name_en' => 'Nader',
                'first_name_ar' => 'جان بيار',
                'middle_name_ar' => 'جورج',
                'last_name_ar' => 'نادر',
                'phone' => '+96170123001',
                'status' => 'Active',
            ],
            [
                'username' => 'r.haddad',
                'email' => 'r.haddad@election.gov.lb',
                'first_name_en' => 'Rita',
                'middle_name_en' => 'Elias',
                'last_name_en' => 'Haddad',
                'first_name_ar' => 'ريتا',
                'middle_name_ar' => 'الياس',
                'last_name_ar' => 'حداد',
                'phone' => '+96170123002',
                'status' => 'Active',
            ],
            [
                'username' => 'commission',
                'email' => 'commission@election.gov.lb',
                'first_name_en' => 'Electoral',
                'middle_name_en' => null,
                'last_name_en' => 'Commission',
                'first_name_ar' => 'هيئة',
                'middle_name_ar' => 'الإشراف',
                'last_name_ar' => 'على الإنتخابات',
                'phone' => '+96170000002',
                'status' => 'Active',
            ],
            [
                'username' => 'a.khoury',
                'email' => 'antoine.khoury@election.gov.lb',
                'first_name_en' => 'Antoine',
                'middle_name_en' => 'Boutros',
                'last_name_en' => 'Khoury',
                'first_name_ar' => 'أنطوان',
                'middle_name_ar' => 'بطرس',
                'last_name_ar' => 'خوري',
                'phone' => '+96170123003',
                'status' => 'Active',
            ],
            [
                'username' => 'e.sarkis',
                'email' => 'elie.sarkis@election.gov.lb',
                'first_name_en' => 'Elie',
                'middle_name_en' => 'Joseph',
                'last_name_en' => 'Sarkis',
                'first_name_ar' => 'إيلي',
                'middle_name_ar' => 'جوزيف',
                'last_name_ar' => 'سركيس',
                'phone' => '+96170123004',
                'status' => 'Active',
            ],
            [
                'username' => 'g.haddad',
                'email' => 'georges.haddad@election.gov.lb',
                'first_name_en' => 'Georges',
                'middle_name_en' => 'Michel',
                'last_name_en' => 'Haddad',
                'first_name_ar' => 'جورج',
                'middle_name_ar' => 'ميشال',
                'last_name_ar' => 'حداد',
                'phone' => '+96170123005',
                'status' => 'Active',
            ],
            [
                'username' => 'm.aoun',
                'email' => 'marie.aoun@election.gov.lb',
                'first_name_en' => 'Marie',
                'middle_name_en' => 'Antoine',
                'last_name_en' => 'Aoun',
                'first_name_ar' => 'ماري',
                'middle_name_ar' => 'أنطوان',
                'last_name_ar' => 'عون',
                'phone' => '+96170123006',
                'status' => 'Active',
            ],
            [
                'username' => 'n.gemayel',
                'email' => 'nadia.gemayel@election.gov.lb',
                'first_name_en' => 'Nadia',
                'middle_name_en' => 'Pierre',
                'last_name_en' => 'Gemayel',
                'first_name_ar' => 'نادية',
                'middle_name_ar' => 'بيار',
                'last_name_ar' => 'الجميل',
                'phone' => '+96170123007',
                'status' => 'Active',
            ],
            [
                'username' => 'party.manager',
                'email' => 'manager@party.com',
                'first_name_en' => 'Party',
                'middle_name_en' => null,
                'last_name_en' => 'Manager',
                'first_name_ar' => 'مدير',
                'middle_name_ar' => null,
                'last_name_ar' => 'الحزب',
                'phone' => '+96170999999',
                'status' => 'Active',
                'is_party_manager' => true // Flag to assign party
            ],
        ];

        // Get a party for the manager
        $party = DB::table('party')->first();
        $partyId = $party ? $party->party_id : null;

        foreach ($users as $userData) {
            // Check if user exists by username or email
            $exists = DB::table('user')
                ->where('username', $userData['username'])
                ->orWhere('email', $userData['email'])
                ->exists();

            if (!$exists) {
                $insertData = [
                    'user_id' => (string) Str::uuid(),
                    'username' => $userData['username'],
                    'password_hash' => Hash::make('Secret123!'),
                    'first_name_en' => $userData['first_name_en'],
                    'middle_name_en' => $userData['middle_name_en'],
                    'last_name_en' => $userData['last_name_en'],
                    'first_name_ar' => $userData['first_name_ar'],
                    'middle_name_ar' => $userData['middle_name_ar'],
                    'last_name_ar' => $userData['last_name_ar'],
                    'email' => $userData['email'],
                    'phone' => $userData['phone'],
                    'status' => $userData['status'],
                ];

                if (isset($userData['is_party_manager']) && $userData['is_party_manager'] && $partyId) {
                    $insertData['party_id'] = $partyId;
                }

                DB::table('user')->insert($insertData);
            }
        }

        $this->command->info('Users seeded successfully with realistic Lebanese names!');
    }
}
