<?php

namespace Tests\Feature\Candidate;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Candidate;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class CandidateTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_candidates()
    {
        Candidate::factory()->count(3)->create();
        $resp = $this->getJson('/v1/candidates');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_candidate()
    {
        $resp = $this->postJson('/v1/candidates', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_candidate()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $payload = [
            'national_id' => 'NID99999',
            'full_name_ar' => 'مرشح',
            'full_name_en' => 'Candidate Test'
        ];

        $resp = $this->postJson('/v1/candidates', $payload);
        $resp->assertStatus(201);
    $resp->assertJsonPath('data.national_id', 'NID99999');
    }
}
