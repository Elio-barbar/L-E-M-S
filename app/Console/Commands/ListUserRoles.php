<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ListUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:roles {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List roles for a user or all users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');

        if ($email) {
            // Show roles for specific user
            $user = DB::table('user')->where('email', $email)->first();
            if (!$user) {
                $this->error("User not found: {$email}");
                return 1;
            }

            $this->info("Roles for {$email}:");
            $roles = DB::table('role_assignment')
                ->join('role', 'role_assignment.role_id', '=', 'role.role_id')
                ->where('role_assignment.user_id', $user->user_id)
                ->select('role.code', 'role.name')
                ->get();

            if ($roles->isEmpty()) {
                $this->line("  (no roles assigned)");
            } else {
                foreach ($roles as $role) {
                    $this->line("  - {$role->code} ({$role->name})");
                }
            }
        } else {
            // Show all users with their roles
            $this->info("All users and their roles:");
            $this->line("");

            $usersWithRoles = DB::table('user')
                ->leftJoin('role_assignment', 'user.user_id', '=', 'role_assignment.user_id')
                ->leftJoin('role', 'role_assignment.role_id', '=', 'role.role_id')
                ->select('user.email', 'role.code', 'role.name')
                ->orderBy('user.email')
                ->get();

            $grouped = $usersWithRoles->groupBy('email');

            foreach ($grouped as $email => $userRoles) {
                $this->line("<fg=cyan>{$email}</>");
                if ($userRoles[0]->code === null) {
                    $this->line("  <fg=yellow>(no roles)</>");
                } else {
                    foreach ($userRoles as $role) {
                        $this->line("  - {$role->code} ({$role->name})");
                    }
                }
                $this->line("");
            }
        }

        return 0;
    }
}
