<?php

namespace Tests\Feature\Staff;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Staff;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class StaffTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_staff()
    {
        Staff::factory()->count(2)->create();
        $resp = $this->getJson('/v1/staff');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_staff()
    {
        $resp = $this->postJson('/v1/staff', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_staff()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $payload = [
            'national_id' => 'NID'.rand(1000,9999),
            'full_name' => 'Test Staff',
            'role' => 'Clerk',
            'phone' => '12345',
            'email' => 'staff@example.test',
        ];

        $resp = $this->postJson('/v1/staff', $payload);
        $resp->assertStatus(201);
    }
}
