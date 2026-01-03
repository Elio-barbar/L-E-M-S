<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Seed the role table with system roles.
     */
    public function run(): void
    {
        $roles = [
            [
                'code' => 'SUPER_ADMIN',
                'name' => 'Super Administrator',
                'description' => 'Full system access with all permissions',
            ],
            [
                'code' => 'ELECTORAL_COMMISSION',
                'name' => 'Electoral Commission',
                'description' => 'Full election management and oversight',
            ],
            [
                'code' => 'ELECTION_MANAGER',
                'name' => 'Election Manager',
                'description' => 'Day-to-day election operations management',
            ],
            [
                'code' => 'POLLING_STATION_MANAGER',
                'name' => 'Polling Station Manager',
                'description' => 'Manages polling station operations',
            ],
            [
                'code' => 'ELECTION_OBSERVER',
                'name' => 'Election Observer',
                'description' => 'Monitors election process and reports',
            ],
            [
                'code' => 'CANDIDATE',
                'name' => 'Candidate',
                'description' => 'Registered election candidate',
            ],
            [
                'code' => 'PARTY_MANAGER',
                'name' => 'Party Manager',
                'description' => 'Manages party data and analytics',
            ],
            [
                'code' => 'PARTY_DELEGATE',
                'name' => 'Party Delegate',
                'description' => 'Party field operations representative',
            ],
            [
                'code' => 'VOTER',
                'name' => 'Voter',
                'description' => 'Registered voter with basic access',
            ],
            [
                'code' => 'STAFF_MANAGER',
                'name' => 'Staff Manager',
                'description' => 'Manages election staff assignments',
            ],
            [
                'code' => 'DATA_ANALYST',
                'name' => 'Data Analyst',
                'description' => 'Views and analyzes election data',
            ],
        ];

        foreach ($roles as $role) {
            $exists = DB::table('role')->where('code', $role['code'])->exists();
            
            if (!$exists) {
                DB::table('role')->insert([
                    'role_id' => (string) Str::uuid(),
                    'code' => $role['code'],
                    'name' => $role['name'],
                    'description' => $role['description'],
                ]);
            }
        }

        $this->command->info('Roles seeded successfully!');
    }
}
