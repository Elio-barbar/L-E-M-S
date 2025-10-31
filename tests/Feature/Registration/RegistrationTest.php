<?php

namespace Tests\Feature\Registration;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Registration;
use App\Models\Voter;
use App\Models\PollingStation;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Laravel\Sanctum\Sanctum;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'Election Manager']);
    }

    public function test_public_can_list_registrations()
    {
        // Create minimal related data chain for two registrations
        for ($i = 0; $i < 2; $i++) {
            $gov = \App\Models\Governorate::create(["gov_id" => (string) \Illuminate\Support\Str::uuid(), 'code' => 'G'.$i, 'name_ar' => 'محافظة', 'name_en' => 'Gov']);
            $district = \App\Models\District::create(['district_id' => (string) \Illuminate\Support\Str::uuid(), 'gov_id' => $gov->gov_id, 'code' => 'D'.$i, 'name_ar' => 'منطقة', 'name_en' => 'Dist']);
            $center = \App\Models\PollingCenter::create(['center_id' => (string) \Illuminate\Support\Str::uuid(), 'district_id' => $district->district_id, 'code' => 'C'.$i, 'name' => 'Center', 'address' => null]);
            $station = \App\Models\PollingStation::create(['station_id' => (string) \Illuminate\Support\Str::uuid(), 'center_id' => $center->center_id, 'code' => 'S'.$i, 'station_no' => $i+1]);

            $election = \App\Models\Election::factory()->create();
            $voter = \App\Models\Voter::factory()->create();

            Registration::create([
                'registration_id' => (string) \Illuminate\Support\Str::uuid(),
                'election_id' => $election->election_id,
                'voter_id' => $voter->voter_id,
                'station_id' => $station->station_id,
            ]);
        }

        $resp = $this->getJson('/v1/registrations');
        $resp->assertStatus(200);
    }

    public function test_unauthenticated_cannot_create_registration()
    {
        $resp = $this->postJson('/v1/registrations', []);
        $resp->assertStatus(401);
    }

    public function test_role_user_can_create_registration()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $voter = Voter::factory()->create();

        $gov = \App\Models\Governorate::create(["gov_id" => (string) \Illuminate\Support\Str::uuid(), 'code' => 'Gx', 'name_ar' => 'محافظة', 'name_en' => 'Gov']);
        $district = \App\Models\District::create(['district_id' => (string) \Illuminate\Support\Str::uuid(), 'gov_id' => $gov->gov_id, 'code' => 'Dx', 'name_ar' => 'منطقة', 'name_en' => 'Dist']);
        $center = \App\Models\PollingCenter::create(['center_id' => (string) \Illuminate\Support\Str::uuid(), 'district_id' => $district->district_id, 'code' => 'Cx', 'name' => 'Center', 'address' => null]);
        $station = \App\Models\PollingStation::create(['station_id' => (string) \Illuminate\Support\Str::uuid(), 'center_id' => $center->center_id, 'code' => 'Sx', 'station_no' => 1]);

        $election = \App\Models\Election::factory()->create();

        $payload = [
            'election_id' => $election->election_id,
            'voter_id' => $voter->voter_id,
            'station_id' => $station->station_id,
        ];

        $resp = $this->postJson('/v1/registrations', $payload);
        $resp->assertStatus(201);
        $this->assertArrayHasKey('data', $resp->json());
    }

    public function test_non_manager_cannot_update_registration()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        // create registration via factory-like manual setup
        $gov = \App\Models\Governorate::create(["gov_id" => (string) \Illuminate\Support\Str::uuid(), 'code' => 'Gx', 'name_ar' => 'محافظة', 'name_en' => 'Gov']);
        $district = \App\Models\District::create(['district_id' => (string) \Illuminate\Support\Str::uuid(), 'gov_id' => $gov->gov_id, 'code' => 'Dx', 'name_ar' => 'منطقة', 'name_en' => 'Dist']);
        $center = \App\Models\PollingCenter::create(['center_id' => (string) \Illuminate\Support\Str::uuid(), 'district_id' => $district->district_id, 'code' => 'Cx', 'name' => 'Center', 'address' => null]);
        $station1 = \App\Models\PollingStation::create(['station_id' => (string) \Illuminate\Support\Str::uuid(), 'center_id' => $center->center_id, 'code' => 'Sx1', 'station_no' => 1]);
        $station2 = \App\Models\PollingStation::create(['station_id' => (string) \Illuminate\Support\Str::uuid(), 'center_id' => $center->center_id, 'code' => 'Sx2', 'station_no' => 2]);

        $election = \App\Models\Election::factory()->create();
        $voter = \App\Models\Voter::factory()->create();

        $reg = Registration::create([
            'registration_id' => (string) \Illuminate\Support\Str::uuid(),
            'election_id' => $election->election_id,
            'voter_id' => $voter->voter_id,
            'station_id' => $station1->station_id,
        ]);

        $resp = $this->putJson('/v1/registrations/'.$reg->registration_id, ['station_id' => $station2->station_id]);
        $resp->assertStatus(403);
    }

    public function test_manager_can_update_registration()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $gov = \App\Models\Governorate::create(["gov_id" => (string) \Illuminate\Support\Str::uuid(), 'code' => 'Gy', 'name_ar' => 'محافظة', 'name_en' => 'Gov']);
        $district = \App\Models\District::create(['district_id' => (string) \Illuminate\Support\Str::uuid(), 'gov_id' => $gov->gov_id, 'code' => 'Dy', 'name_ar' => 'منطقة', 'name_en' => 'Dist']);
        $center = \App\Models\PollingCenter::create(['center_id' => (string) \Illuminate\Support\Str::uuid(), 'district_id' => $district->district_id, 'code' => 'Cy', 'name' => 'Center', 'address' => null]);
        $station1 = \App\Models\PollingStation::create(['station_id' => (string) \Illuminate\Support\Str::uuid(), 'center_id' => $center->center_id, 'code' => 'Sy1', 'station_no' => 1]);
        $station2 = \App\Models\PollingStation::create(['station_id' => (string) \Illuminate\Support\Str::uuid(), 'center_id' => $center->center_id, 'code' => 'Sy2', 'station_no' => 2]);

        $election = \App\Models\Election::factory()->create();
        $voter = \App\Models\Voter::factory()->create();

        $reg = Registration::create([
            'registration_id' => (string) \Illuminate\Support\Str::uuid(),
            'election_id' => $election->election_id,
            'voter_id' => $voter->voter_id,
            'station_id' => $station1->station_id,
        ]);

        $resp = $this->putJson('/v1/registrations/'.$reg->registration_id, ['station_id' => $station2->station_id]);
        $resp->assertStatus(200);
        $this->assertDatabaseHas('registration', ['registration_id' => $reg->registration_id, 'station_id' => $station2->station_id]);
    }

    public function test_non_manager_cannot_delete_registration()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $gov = \App\Models\Governorate::create(["gov_id" => (string) \Illuminate\Support\Str::uuid(), 'code' => 'Gz', 'name_ar' => 'محافظة', 'name_en' => 'Gov']);
        $district = \App\Models\District::create(['district_id' => (string) \Illuminate\Support\Str::uuid(), 'gov_id' => $gov->gov_id, 'code' => 'Dz', 'name_ar' => 'منطقة', 'name_en' => 'Dist']);
        $center = \App\Models\PollingCenter::create(['center_id' => (string) \Illuminate\Support\Str::uuid(), 'district_id' => $district->district_id, 'code' => 'Cz', 'name' => 'Center', 'address' => null]);
        $station = \App\Models\PollingStation::create(['station_id' => (string) \Illuminate\Support\Str::uuid(), 'center_id' => $center->center_id, 'code' => 'Sz', 'station_no' => 1]);

        $election = \App\Models\Election::factory()->create();
        $voter = \App\Models\Voter::factory()->create();

        $reg = Registration::create([
            'registration_id' => (string) \Illuminate\Support\Str::uuid(),
            'election_id' => $election->election_id,
            'voter_id' => $voter->voter_id,
            'station_id' => $station->station_id,
        ]);

        $resp = $this->deleteJson('/v1/registrations/'.$reg->registration_id);
        $resp->assertStatus(403);
    }

    public function test_manager_can_delete_registration()
    {
        $role = Role::where('name','Election Manager')->first();
        $user = User::factory()->create();
        $user->assignRole($role->name);
        Sanctum::actingAs($user);

        $gov = \App\Models\Governorate::create(["gov_id" => (string) \Illuminate\Support\Str::uuid(), 'code' => 'Gw', 'name_ar' => 'محافظة', 'name_en' => 'Gov']);
        $district = \App\Models\District::create(['district_id' => (string) \Illuminate\Support\Str::uuid(), 'gov_id' => $gov->gov_id, 'code' => 'Dw', 'name_ar' => 'منطقة', 'name_en' => 'Dist']);
        $center = \App\Models\PollingCenter::create(['center_id' => (string) \Illuminate\Support\Str::uuid(), 'district_id' => $district->district_id, 'code' => 'Cw', 'name' => 'Center', 'address' => null]);
        $station = \App\Models\PollingStation::create(['station_id' => (string) \Illuminate\Support\Str::uuid(), 'center_id' => $center->center_id, 'code' => 'Sw', 'station_no' => 1]);

        $election = \App\Models\Election::factory()->create();
        $voter = \App\Models\Voter::factory()->create();

        $reg = Registration::create([
            'registration_id' => (string) \Illuminate\Support\Str::uuid(),
            'election_id' => $election->election_id,
            'voter_id' => $voter->voter_id,
            'station_id' => $station->station_id,
        ]);

        $resp = $this->deleteJson('/v1/registrations/'.$reg->registration_id);
        $resp->assertStatus(204);
        $this->assertDatabaseMissing('registration', ['registration_id' => $reg->registration_id]);
    }
}
