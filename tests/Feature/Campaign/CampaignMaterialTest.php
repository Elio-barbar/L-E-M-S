<?php

namespace Tests\Feature\Campaign;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class CampaignMaterialTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_cannot_list_or_create_materials()
    {
        $resp = $this->getJson('/v1/campaign-materials');
        $resp->assertStatus(401);

        $resp2 = $this->postJson('/v1/campaign-materials', []);
        $resp2->assertStatus(401);
    }

    public function test_authenticated_user_can_create_material()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'election_id' => \App\Models\Election::factory()->create()->election_id,
            'subject_type' => 'Candidate',
            'subject_id' => 'some-id',
            'type' => 'Poster',
            'url_or_hash' => 'https://example.com/poster.jpg',
        ];

        $resp = $this->postJson('/v1/campaign-materials', $payload);
        $resp->assertStatus(201);
        $this->assertDatabaseHas('campaign_material', ['type' => 'Poster', 'url_or_hash' => 'https://example.com/poster.jpg']);
    }

    public function test_non_manager_cannot_approve_material()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $material = \App\Models\CampaignMaterial::factory()->create();

        $resp = $this->putJson('/v1/campaign-materials/'.$material->material_id, ['approved' => true]);
        $resp->assertStatus(403);
    }

    public function test_manager_can_approve_material()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $material = \App\Models\CampaignMaterial::factory()->create();

        $resp = $this->putJson('/v1/campaign-materials/'.$material->material_id, ['approved' => true]);
        $resp->assertStatus(200);
        $this->assertDatabaseHas('campaign_material', ['material_id' => $material->material_id, 'approved' => 1]);
    }
}
