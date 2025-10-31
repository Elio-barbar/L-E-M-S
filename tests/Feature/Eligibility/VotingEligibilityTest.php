<?php

namespace Tests\Feature\Eligibility;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\VotingEligibility;
use App\Models\Voter;
use App\Models\District;
use App\Models\Election;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class VotingEligibilityTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_eligibility()
    {
        VotingEligibility::factory()->count(2)->create();
        $resp = $this->getJson('/v1/eligibility');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_eligibility()
    {
        $resp = $this->postJson('/v1/eligibility', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_eligibility()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $voter = Voter::factory()->create();
        $district = District::factory()->create();
        $election = Election::factory()->create();
        $zone = \App\Models\ElectoralZone::factory()->create();

        $payload = [
            'election_id' => $election->election_id,
            'voter_id' => $voter->voter_id,
            'zone_id' => $zone->zone_id,
            'district_id' => $district->district_id,
            'is_eligible' => true,
        ];

        $resp = $this->postJson('/v1/eligibility', $payload);
        $resp->assertStatus(201);
    }
}
