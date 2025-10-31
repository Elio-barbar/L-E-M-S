<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view-elections', 'manage-elections', 'view-results', 'manage-users', 'system-settings'
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $super = Role::firstOrCreate(['name' => 'Super Admin']);
        $super->givePermissionTo(Permission::all());

        $commission = Role::firstOrCreate(['name' => 'Electoral Commission']);
        $commission->givePermissionTo(['view-elections','view-results']);

        $voter = Role::firstOrCreate(['name' => 'Voter']);
        $voter->givePermissionTo(['view-elections']);
    }
}
