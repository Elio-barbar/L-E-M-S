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

        // create an example party
        $party = Party::firstOrCreate([
            'name' => 'Example Party',
        ], [
            'party_id' => (string) Str::uuid(),
            'acronym' => 'EXP',
            'registration_no' => 'REG-0001',
        ]);

        // assign the seeded admin user to this party if present
        $admin = User::where('email', 'admin@lems.test')->first();
        if ($admin) {
            $admin->assignRole($pm->name);
            $admin->party_id = $party->party_id;
            $admin->save();
        }
    }
}
