<?php

namespace Tests\Feature\DelegateAccreditation;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\DelegateAccreditation;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class DelegateAccreditationTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_accreditations()
    {
        DelegateAccreditation::factory()->count(2)->create();
        $resp = $this->getJson('/v1/accreditations');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_accreditation()
    {
        $resp = $this->postJson('/v1/accreditations', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_accreditation()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $payload = DelegateAccreditation::factory()->make()->toArray();
        unset($payload['acc_id']);

        $resp = $this->postJson('/v1/accreditations', $payload);
        $resp->assertStatus(201);
    }
}
