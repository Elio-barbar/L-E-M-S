<?php

namespace Tests\Feature\Polling;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\PollingCenter;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class PollingCenterTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_centers()
    {
        PollingCenter::factory()->count(2)->create();
        $resp = $this->getJson('/v1/centers');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_center()
    {
        $resp = $this->postJson('/v1/centers', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_center()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $payload = PollingCenter::factory()->make()->toArray();
        // remove center_id if present and unique code collision
        unset($payload['center_id']);

        $resp = $this->postJson('/v1/centers', $payload);
        $resp->assertStatus(201);
    }
}
