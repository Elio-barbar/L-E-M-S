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
        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@lems.test',
                'first_name_en' => 'System',
                'middle_name_en' => 'Super',
                'last_name_en' => 'Administrator',
                'first_name_ar' => 'مدير',
                'middle_name_ar' => 'النظام',
                'last_name_ar' => 'العام',
                'phone' => '+96170000001',
                'status' => 'Active',
            ],
            [
                'username' => 'commission',
                'email' => 'commission@lems.test',
                'first_name_en' => 'Electoral',
                'middle_name_en' => null,
                'last_name_en' => 'Commission',
                'first_name_ar' => 'هيئة',
                'middle_name_ar' => null,
                'last_name_ar' => 'الإنتخابات',
                'phone' => '+96170000002',
                'status' => 'Active',
            ],
            [
                'username' => 'manager1',
                'email' => 'manager@lems.test',
                'first_name_en' => 'Ahmad',
                'middle_name_en' => 'Ali',
                'last_name_en' => 'Khoury',
                'first_name_ar' => 'أحمد',
                'middle_name_ar' => 'علي',
                'last_name_ar' => 'خوري',
                'phone' => '+96170000003',
                'status' => 'Active',
            ],
            [
                'username' => 'observer1',
                'email' => 'observer@lems.test',
                'first_name_en' => 'Maria',
                'middle_name_en' => 'Georges',
                'last_name_en' => 'Haddad',
                'first_name_ar' => 'ماريا',
                'middle_name_ar' => 'جورج',
                'last_name_ar' => 'حداد',
                'phone' => '+96170000004',
                'status' => 'Active',
            ],
        ];

        foreach ($users as $userData) {
            DB::table('user')->insert([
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
            ]);
        }

        $this->command->info('Users seeded successfully!');
    }
}
