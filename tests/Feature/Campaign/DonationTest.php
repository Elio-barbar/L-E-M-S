<?php

namespace Tests\Feature\Campaign;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Donor;
use App\Models\Donation;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_cannot_create_donation()
    {
        $resp = $this->postJson('/v1/donations', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_donation()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $donor = Donor::factory()->create();

        $payload = [
            'election_id' => \App\Models\Election::factory()->create()->election_id,
            'donor_id' => $donor->donor_id,
            'amount' => 100.00,
            'currency' => 'USD',
            'method' => 'Bank',
        ];

        $resp = $this->postJson('/v1/donations', $payload);
        $resp->assertStatus(201);
        $this->assertDatabaseHas('donation', ['donor_id' => $donor->donor_id, 'amount' => 100.00]);
    }
}
