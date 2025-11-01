<?php

namespace Tests\Feature\Party;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;
use App\Models\User;
use App\Models\Voter;
use App\Models\Party;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Laravel\Sanctum\Sanctum;

class VoterSentimentTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();

        // ensure roles and permissions exist
        Permission::firstOrCreate(['name' => 'manage-party-data']);
        Role::firstOrCreate(['name' => 'Party Manager']);
        Role::firstOrCreate(['name' => 'Party Delegate']);
    }

    public function test_unauthenticated_cannot_access_party_index()
    {
    $response = $this->getJson('/v1/party');
        $response->assertStatus(401);
    }

    public function test_authenticated_without_role_forbidden()
    {
        $user = User::factory()->create();
    Sanctum::actingAs($user);

    $response = $this->getJson('/v1/party');
        $response->assertStatus(403);
    }

    public function test_party_manager_can_access_index_and_post_opinion()
    {
        $role = Role::where('name', 'Party Manager')->first();

        $party = Party::create([
            'party_id' => (string) Str::uuid(),
            'name' => 'Test Party'
        ]);

        $user = User::factory()->create(['party_id' => $party->party_id]);
        $user->assignRole($role->name);

        Sanctum::actingAs($user, [], 'sanctum');

    $index = $this->getJson('/v1/party');
        $index->assertStatus(200);

        // create an election
        $election = \App\Models\Election::create([
            'election_id' => (string) Str::uuid(),
            'code' => 'TEST2024',
            'name' => 'Test Election 2024',
            'type' => 'Parliamentary',
            'election_date' => now()->addMonths(2)->toDateString(),
            'status' => 'Planned'
        ]);

        // create a voter to post opinion against
        $voter = Voter::create([
            'voter_id' => (string) Str::uuid(),
            'national_id' => 'NID12345',
            'full_name_ar' => 'اختبار',
            'full_name_en' => 'Test Voter'
        ]);

        $payload = [
            'election_id' => $election->election_id,
            'sentiment' => 'With',
            'notes' => 'Supportive',
            'survey_date' => now()->toDateString(),
        ];

    $post = $this->postJson("/v1/party/voters/{$voter->voter_id}/opinions", $payload);
        $post->assertStatus(201);
        $post->assertJsonPath('data.voter_id', $voter->voter_id);
    }
}
