<?php

namespace Tests\Feature\Campaign;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class CampaignEventTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_cannot_list_or_create_events()
    {
        $resp = $this->getJson('/v1/campaign-events');
        $resp->assertStatus(401);

        $resp2 = $this->postJson('/v1/campaign-events', []);
        $resp2->assertStatus(401);
    }

    public function test_authenticated_user_can_create_event()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'election_id' => \App\Models\Election::factory()->create()->election_id,
            'subject_type' => 'Candidate',
            'subject_id' => 'some-id',
            'title' => 'Town Hall',
            'description' => 'Local town hall meeting',
            'start_time' => now()->toIsoString(),
            'end_time' => now()->addHours(2)->toIsoString(),
            'location' => 'Main Hall',
        ];

    $resp = $this->postJson('/v1/campaign-events', $payload);
    $resp->assertStatus(201);
    // DB columns are name and venue per migration
    $this->assertDatabaseHas('campaign_event', ['name' => 'Town Hall', 'venue' => 'Main Hall']);
    }

    public function test_non_manager_cannot_delete_event()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $event = \App\Models\CampaignEvent::factory()->create();

        $resp = $this->deleteJson('/v1/campaign-events/'.$event->event_id);
        $resp->assertStatus(403);
    }

    public function test_manager_can_delete_event()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $event = \App\Models\CampaignEvent::factory()->create();

        $resp = $this->deleteJson('/v1/campaign-events/'.$event->event_id);
        $resp->assertStatus(204);
        $this->assertDatabaseMissing('campaign_event', ['event_id' => $event->event_id]);
    }
}
