<?php

namespace Tests\Feature\Staff;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\StaffAssignment;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class StaffAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_assignments()
    {
        StaffAssignment::factory()->count(2)->create();
        $resp = $this->getJson('/v1/assignments');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_assignment()
    {
        $resp = $this->postJson('/v1/assignments', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_assignment()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

    $payload = StaffAssignment::factory()->make()->toArray();
    // remove staff_asg_id since endpoint will generate it
    unset($payload['staff_asg_id']);

        $resp = $this->postJson('/v1/assignments', $payload);
        $resp->assertStatus(201);
    }
}
