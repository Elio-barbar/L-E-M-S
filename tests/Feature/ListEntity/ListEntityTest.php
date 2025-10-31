<?php

namespace Tests\Feature\ListEntity;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\ListEntity;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class ListEntityTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_lists()
    {
        ListEntity::factory()->count(4)->create();
        $resp = $this->getJson('/v1/lists');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_list()
    {
        $resp = $this->postJson('/v1/lists', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_list()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $payload = [
            'election_id' => (string) \Illuminate\Support\Str::uuid(),
            'zone_id' => (string) \Illuminate\Support\Str::uuid(),
            'name' => 'Test List'
        ];

        $resp = $this->postJson('/v1/lists', $payload);
        $resp->assertStatus(201);
        $resp->assertJsonPath('data.name', 'Test List');
    }
}
