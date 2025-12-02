<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AssignRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:assign-role {email} {role}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign a role to a user by email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $roleCode = strtoupper($this->argument('role'));

        // Find user
        $user = DB::table('user')->where('email', $email)->first();
        if (!$user) {
            $this->error("User not found: {$email}");
            return 1;
        }

        // Find role
        $role = DB::table('role')->where('code', $roleCode)->first();
        if (!$role) {
            $this->error("Role not found: {$roleCode}");
            $this->info("Available roles:");
            $roles = DB::table('role')->select('code', 'name')->get();
            foreach ($roles as $r) {
                $this->line("  - {$r->code} ({$r->name})");
            }
            return 1;
        }

        // Check if user already has this role
        $existing = DB::table('role_assignment')
            ->where('user_id', $user->user_id)
            ->where('role_id', $role->role_id)
            ->exists();

        if ($existing) {
            $this->warn("User already has role: {$role->name}");
            return 0;
        }

        // Assign role
        DB::table('role_assignment')->insert([
            'role_asg_id' => (string) Str::uuid(),
            'user_id' => $user->user_id,
            'role_id' => $role->role_id,
        ]);

        $this->info("✓ Role '{$role->name}' assigned to {$email}");

        // Show all user roles
        $this->line("\nCurrent roles for {$email}:");
        $userRoles = DB::table('role_assignment')
            ->join('role', 'role_assignment.role_id', '=', 'role.role_id')
            ->where('role_assignment.user_id', $user->user_id)
            ->select('role.code', 'role.name')
            ->get();

        foreach ($userRoles as $r) {
            $this->line("  - {$r->code} ({$r->name})");
        }

        return 0;
    }
}
