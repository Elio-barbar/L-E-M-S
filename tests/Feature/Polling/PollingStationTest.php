<?php

namespace Tests\Feature\Polling;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\PollingStation;
use App\Models\PollingCenter;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class PollingStationTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_stations()
    {
        PollingStation::factory()->count(2)->create();
        $resp = $this->getJson('/v1/stations');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_station()
    {
        $resp = $this->postJson('/v1/stations', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_station()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $center = PollingCenter::factory()->create();
        $payload = PollingStation::factory()->make(['center_id' => $center->center_id])->toArray();
        unset($payload['station_id']);

        $resp = $this->postJson('/v1/stations', $payload);
        $resp->assertStatus(201);
    }
}
