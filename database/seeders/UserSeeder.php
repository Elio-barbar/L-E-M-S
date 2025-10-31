<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate([
            'email' => 'admin@lems.test'
        ], [
            'name' => 'System Administrator',
            'password' => Hash::make('Secret123!'),
            'status' => 'Active'
        ]);

        $admin->assignRole('Super Admin');
    }
}
