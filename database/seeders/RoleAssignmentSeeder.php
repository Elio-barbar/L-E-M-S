<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleAssignmentSeeder extends Seeder
{
    /**
     * Seed the role_assignment junction table.
     * Assigns roles to users.
     */
    public function run(): void
    {
        // Get all users and roles
        $users = DB::table('user')->get();
        $roles = DB::table('role')->get();

        if ($users->count() === 0 || $roles->count() === 0) {
            $this->command->error('Users and Roles must be seeded first!');
            return;
        }

        // Create a map of role codes to role IDs for easy access
        $roleMap = [];
        foreach ($roles as $role) {
            $roleMap[$role->code] = $role->role_id;
        }

        // Assign roles to users (each user gets 1-2 roles)
        foreach ($users as $user) {
            // Determine role based on email or randomly
            $primaryRole = null;
            
            if (str_contains($user->email, 'admin')) {
                $primaryRole = $roleMap['SUPER_ADMIN'] ?? null;
            } elseif ($user->username === 'party.manager') {
                $primaryRole = $roleMap['PARTY_MANAGER'] ?? null;
            } elseif (str_contains($user->email, 'commission')) {
                $primaryRole = $roleMap['ELECTORAL_COMMISSION'] ?? null;
            } elseif (str_contains($user->email, 'manager')) {
                $primaryRole = $roleMap['ELECTION_MANAGER'] ?? null;
            } elseif (str_contains($user->email, 'observer')) {
                $primaryRole = $roleMap['ELECTION_OBSERVER'] ?? null;
            } else {
                // Random role for other users
                $roleKeys = array_keys($roleMap);
                $primaryRole = $roleMap[$roleKeys[array_rand($roleKeys)]];
            }

            if ($primaryRole) {
                // Check if assignment already exists
                $exists = DB::table('role_assignment')
                    ->where('user_id', $user->user_id)
                    ->where('role_id', $primaryRole)
                    ->exists();
                
                if (!$exists) {
                    DB::table('role_assignment')->insert([
                        'role_asg_id' => (string) Str::uuid(),
                        'user_id' => $user->user_id,
                        'role_id' => $primaryRole,
                        'start_ts' => now()->subMonths(rand(1, 12)),
                        'end_ts' => null, // Active role
                    ]);
                }
            }

            // 30% chance of having a secondary role
            if (rand(1, 100) <= 30 && isset($roleMap['VOTER'])) {
                // Check if assignment already exists
                $exists = DB::table('role_assignment')
                    ->where('user_id', $user->user_id)
                    ->where('role_id', $roleMap['VOTER'])
                    ->exists();
                
                if (!$exists && $roleMap['VOTER'] !== $primaryRole) {
                    DB::table('role_assignment')->insert([
                        'role_asg_id' => (string) Str::uuid(),
                        'user_id' => $user->user_id,
                        'role_id' => $roleMap['VOTER'],
                        'start_ts' => now()->subMonths(rand(1, 12)),
                        'end_ts' => null,
                    ]);
                }
            }
        }

        $this->command->info('Role assignments seeded successfully!');
    }
}
