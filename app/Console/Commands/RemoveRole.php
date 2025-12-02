<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RemoveRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:remove-role {email} {role}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove a role from a user by email';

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
            return 1;
        }

        // Remove role
        $deleted = DB::table('role_assignment')
            ->where('user_id', $user->user_id)
            ->where('role_id', $role->role_id)
            ->delete();

        if ($deleted) {
            $this->info("✓ Role '{$role->name}' removed from {$email}");
        } else {
            $this->warn("User did not have role: {$role->name}");
        }

        // Show remaining roles
        $this->line("\nRemaining roles for {$email}:");
        $userRoles = DB::table('role_assignment')
            ->join('role', 'role_assignment.role_id', '=', 'role.role_id')
            ->where('role_assignment.user_id', $user->user_id)
            ->select('role.code', 'role.name')
            ->get();

        if ($userRoles->isEmpty()) {
            $this->line("  (no roles)");
        } else {
            foreach ($userRoles as $r) {
                $this->line("  - {$r->code} ({$r->name})");
            }
        }

        return 0;
    }
}
