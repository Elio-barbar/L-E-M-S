<?php

namespace Tests\Feature\Voter;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Voter;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class VoterTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_voters()
    {
        Voter::factory()->count(3)->create();
        $resp = $this->getJson('/v1/voters');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_voter()
    {
        $resp = $this->postJson('/v1/voters', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_voter()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $payload = [
            'national_id' => 'NID12345',
            'full_name_ar' => 'ناخب',
            'full_name_en' => 'Voter Test'
        ];

        $resp = $this->postJson('/v1/voters', $payload);
        $resp->assertStatus(201);
        $resp->assertJsonPath('data.national_id', 'NID12345');
    }
}
