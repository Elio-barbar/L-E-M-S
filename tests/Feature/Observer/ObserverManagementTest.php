<?php

namespace Tests\Feature\Observer;

use App\Models\Election;
use App\Models\PollingStation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ObserverManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $commissionUser;
    private User $observerUser;
    private User $publicUser;
    private Election $election;

    public function setUp(): void
    {
        parent::setUp();

        // Create roles
        Role::firstOrCreate(['name' => 'Electoral Commission']);
        Role::firstOrCreate(['name' => 'Observer']);

        // Create election
        $this->election = Election::create([
            'election_id' => (string) Str::uuid(),
            'code' => 'OBS2022',
            'name' => 'Test Election 2022',
            'election_date' => '2022-05-15',
            'type' => 'Parliamentary',
            'status' => 'Active'
        ]);

        // Create electoral commission user
        $this->commissionUser = User::factory()->create();
        $this->commissionUser->assignRole('Electoral Commission');

        // Create observer user
        $this->observerUser = User::factory()->create();
        $this->observerUser->assignRole('Observer');

        // Create public user (no role)
        $this->publicUser = User::factory()->create();
    }

    /** @test */
    public function it_requires_authentication_to_create_observer_mission()
    {
        $response = $this->postJson('/api/v1/observers/missions', [
            'election_id' => $this->election->election_id,
            'org_name' => 'Test Observer Organization',
            'type' => 'Domestic'
        ]);
        
        $response->assertStatus(401);
    }

    /** @test */
    public function it_requires_electoral_commission_role_to_create_mission()
    {
        Sanctum::actingAs($this->publicUser);

        $response = $this->postJson('/api/v1/observers/missions', [
            'election_id' => $this->election->election_id,
            'org_name' => 'Test Observer Organization',
            'type' => 'Domestic'
        ]);
        
        $response->assertStatus(403);
    }

    /** @test */
    public function it_allows_electoral_commission_to_create_mission()
    {
        Sanctum::actingAs($this->commissionUser);

        $missionData = [
            'election_id' => $this->election->election_id,
            'organization_name' => 'Lebanese Association for Democratic Elections',
            'mission_type' => 'domestic',
            'contact_person' => 'John Doe',
            'contact_email' => 'contact@lade.org.lb',
            'contact_phone' => '+96170123456',
            'deployment_plan' => 'Deploying 200 observers across all polling stations'
        ];

        $response = $this->postJson('/api/v1/observers/missions', $missionData);
        
        $response->assertStatus(201)
            ->assertJsonPath('data.organization_name', 'Lebanese Association for Democratic Elections')
            ->assertJsonPath('data.status', 'pending_approval');
    }

    /** @test */
    public function it_validates_required_fields_for_mission()
    {
        Sanctum::actingAs($this->commissionUser);

        $response = $this->postJson('/api/v1/observers/missions', []);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'organization_name',
                'mission_type'
            ]);
    }

    /** @test */
    public function it_validates_mission_type_enum()
    {
        Sanctum::actingAs($this->commissionUser);

        $missionData = [
            'election_id' => $this->election->election_id,
            'org_name' => 'Test Organization',
            'type' => 'invalid_type',
            'contact_person' => 'John Doe'
        ];

        $response = $this->postJson('/api/v1/observers/missions', $missionData);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['mission_type']);
    }

    /** @test */
    public function it_accepts_domestic_and_international_mission_types()
    {
        Sanctum::actingAs($this->commissionUser);

        // Test domestic
        $domesticMission = [
            'election_id' => $this->election->election_id,
            'organization_name' => 'Domestic Observer Group',
            'mission_type' => 'domestic',
            'contact_person' => 'John Doe'
        ];

        $response = $this->postJson('/api/v1/observers/missions', $domesticMission);
        $response->assertStatus(201);

        // Test international
        $internationalMission = [
            'election_id' => $this->election->election_id,
            'organization_name' => 'International Election Monitoring Team',
            'mission_type' => 'international',
            'contact_person' => 'Jane Smith'
        ];

        $response = $this->postJson('/api/v1/observers/missions', $internationalMission);
        $response->assertStatus(201);
    }

    /** @test */
    public function it_lists_observer_missions_with_pagination()
    {
        Sanctum::actingAs($this->commissionUser);

        // Create multiple missions
        for ($i = 0; $i < 15; $i++) {
            DB::table('observer_mission')->insert([
                'mission_id' => (string) Str::uuid(),
                'org_name' => 'Organization ' . $i,
                'type' => 'Domestic',
                'contact_person' => 'Contact ' . $i,
                'contact_email' => 'contact' . $i . '@example.com',
                'contact_phone' => '+96170' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'accreditation_status' => 'approved',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        $response = $this->getJson('/api/v1/observers/missions');
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'current_page',
                    'data',
                    'per_page'
                ]
            ]);
    }

    /** @test */
    public function it_creates_accreditation_with_auto_generated_badge_number()
    {
        Sanctum::actingAs($this->commissionUser);

        // Create a mission first
        $missionId = (string) Str::uuid();
        DB::table('observer_mission')->insert([
            'mission_id' => $missionId,
            'org_name' => 'Test Organization',
            'type' => 'Domestic',
            'contact_person' => 'John Doe',
            'contact_email' => 'john@example.com',
            'contact_phone' => '+96170123456',
            'accreditation_status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $accreditationData = [
            'mission_id' => $missionId,
            'observer_name' => 'Jane Doe Observer',
            'observer_id_number' => 'LB12345678',
            'observer_email' => 'observer@example.com',
            'observer_phone' => '+96170123456',
            'valid_from' => now()->toDateString(),
            'valid_until' => now()->addDays(30)->toDateString()
        ];

        $response = $this->postJson('/api/v1/observers/accreditations', $accreditationData);
        
        $response->assertStatus(201)
            ->assertJsonPath('data.status', 'pending');

        // Verify badge number format: OBS-YYYYMMDD-XXXXX
        $badgeNumber = $response->json('data.badge_number');
        $this->assertMatchesRegularExpression('/^OBS-\d{8}-\d{5}$/', $badgeNumber);
    }

    /** @test */
    public function it_validates_required_fields_for_accreditation()
    {
        Sanctum::actingAs($this->commissionUser);

        $response = $this->postJson('/api/v1/observers/accreditations', []);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'mission_id',
                'observer_name',
                'observer_id_number',
                'valid_from',
                'valid_until'
            ]);
    }

    /** @test */
    public function it_updates_accreditation_status()
    {
        Sanctum::actingAs($this->commissionUser);

        // Create mission first
        $missionId = (string) Str::uuid();
        DB::table('observer_mission')->insert([
            'mission_id' => $missionId,
            'org_name' => 'Test Organization',
            'type' => 'Domestic',
            'accreditation_status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $accreditationId = (string) Str::uuid();
        DB::table('observer_accreditation')->insert([
            'obs_acc_id' => $accreditationId,
            'mission_id' => $missionId,
            'holder_name' => 'Jane Doe',
            'observer_id_number' => 'LB12345678',
            'badge_no' => 'OBS-20220515-00001',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->putJson('/api/v1/observers/accreditations/' . $accreditationId, [
            'status' => 'approved'
        ]);
        
        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'approved');
    }

    /** @test */
    public function it_allows_observer_to_submit_report()
    {
        Sanctum::actingAs($this->observerUser);

        // Create mission first
        $missionId = (string) Str::uuid();
        DB::table('observer_mission')->insert([
            'mission_id' => $missionId,
            'org_name' => 'Test Organization',
            'type' => 'Domestic',
            'accreditation_status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Create accreditation for observer
        $accreditationId = (string) Str::uuid();
        DB::table('observer_accreditation')->insert([
            'obs_acc_id' => $accreditationId,
            'mission_id' => $missionId,
            'holder_name' => $this->observerUser->name,
            'observer_id_number' => 'LB12345678',
            'badge_no' => 'OBS-20220515-00001',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $reportData = [
            'obs_acc_id' => $accreditationId,
            'election_id' => $this->election->election_id,
            'report_type' => 'voting',
            'report_content' => 'Voting process observed to be orderly with proper protocols followed',
            'assessment_level' => 'satisfactory',
            'observed_at' => now()->toDateTimeString()
        ];

        $response = $this->postJson('/api/v1/observers/reports', $reportData);
        
        $response->assertStatus(201)
            ->assertJsonPath('data.report_type', 'voting')
            ->assertJsonPath('data.assessment_level', 'satisfactory');
    }

    /** @test */
    public function it_validates_report_type_enum()
    {
        Sanctum::actingAs($this->observerUser);

        $reportData = [
            'obs_acc_id' => (string) Str::uuid(),
            'election_id' => $this->election->election_id,
            'report_type' => 'invalid_type',
            'report_content' => 'Test content'
        ];

        $response = $this->postJson('/api/v1/observers/reports', $reportData);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['report_type']);
    }

    /** @test */
    public function it_validates_valid_report_types()
    {
        Sanctum::actingAs($this->observerUser);

        // Create mission first
        $missionId = (string) Str::uuid();
        DB::table('observer_mission')->insert([
            'mission_id' => $missionId,
            'org_name' => 'Test Organization',
            'type' => 'Domestic',
            'accreditation_status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $accreditationId = (string) Str::uuid();
        DB::table('observer_accreditation')->insert([
            'obs_acc_id' => $accreditationId,
            'mission_id' => $missionId,
            'holder_name' => $this->observerUser->name,
            'observer_id_number' => 'LB12345678',
            'badge_no' => 'OBS-20220515-00001',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $validTypes = ['opening', 'voting', 'closing', 'counting', 'incident', 'general'];

        foreach ($validTypes as $type) {
            $reportData = [
                'obs_acc_id' => $accreditationId,
                'election_id' => $this->election->election_id,
                'report_type' => $type,
                'report_content' => 'Test report for ' . $type,
                'assessment_level' => 'satisfactory'
            ];

            $response = $this->postJson('/api/v1/observers/reports', $reportData);
            $response->assertStatus(201);
        }
    }

    /** @test */
    public function it_validates_assessment_level_enum()
    {
        Sanctum::actingAs($this->observerUser);

        $reportData = [
            'obs_acc_id' => (string) Str::uuid(),
            'election_id' => $this->election->election_id,
            'report_type' => 'voting',
            'report_content' => 'Test content',
            'assessment_level' => 'invalid_level'
        ];

        $response = $this->postJson('/api/v1/observers/reports', $reportData);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['assessment_level']);
    }

    /** @test */
    public function it_validates_valid_assessment_levels()
    {
        Sanctum::actingAs($this->observerUser);

        // Create mission first
        $missionId = (string) Str::uuid();
        DB::table('observer_mission')->insert([
            'mission_id' => $missionId,
            'org_name' => 'Test Organization',
            'type' => 'Domestic',
            'accreditation_status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $accreditationId = (string) Str::uuid();
        DB::table('observer_accreditation')->insert([
            'obs_acc_id' => $accreditationId,
            'mission_id' => $missionId,
            'holder_name' => $this->observerUser->name,
            'observer_id_number' => 'LB12345678',
            'badge_no' => 'OBS-20220515-00001',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $validLevels = ['satisfactory', 'minor_issues', 'major_concerns', 'critical'];

        foreach ($validLevels as $level) {
            $reportData = [
                'obs_acc_id' => $accreditationId,
                'election_id' => $this->election->election_id,
                'report_type' => 'voting',
                'report_content' => 'Test report with ' . $level . ' assessment',
                'assessment_level' => $level
            ];

            $response = $this->postJson('/api/v1/observers/reports', $reportData);
            $response->assertStatus(201);
        }
    }

    /** @test */
    public function it_allows_public_access_to_observer_statistics()
    {
        // No authentication required
        $response = $this->getJson('/api/v1/observers/statistics?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'total_missions',
                    'total_accredited_observers',
                    'total_reports',
                    'reports_by_type',
                    'assessment_summary'
                ]
            ]);
    }

    /** @test */
    public function it_retrieves_observer_statistics_with_aggregated_data()
    {
        // Create sample data
        $missionId = (string) Str::uuid();
        DB::table('observer_mission')->insert([
            'mission_id' => $missionId,
            'org_name' => 'Test Organization',
            'type' => 'Domestic',
            'contact_person' => 'John Doe',
            'accreditation_status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $accreditationId = (string) Str::uuid();
        DB::table('observer_accreditation')->insert([
            'obs_acc_id' => $accreditationId,
            'mission_id' => $missionId,
            'holder_name' => 'Jane Doe',
            'observer_id_number' => 'LB12345678',
            'badge_no' => 'OBS-20220515-00001',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('observer_report')->insert([
            'obs_report_id' => (string) Str::uuid(),
            'mission_id' => $missionId,
            'election_id' => $this->election->election_id,
            'scope' => 'Station',
            'submitted_ts' => now(),
            'findings_json' => json_encode(['finding' => 'Test report']),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->getJson('/api/v1/observers/statistics?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertGreaterThanOrEqual(1, $data['total_missions']);
        $this->assertGreaterThanOrEqual(1, $data['total_accredited_observers']);
        $this->assertGreaterThanOrEqual(1, $data['total_reports']);
    }

    /** @test */
    public function it_filters_reports_by_assessment_level()
    {
        Sanctum::actingAs($this->observerUser);

        $response = $this->getJson('/api/v1/observers/reports?assessment_level=critical');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_filters_reports_by_report_type()
    {
        Sanctum::actingAs($this->observerUser);

        $response = $this->getJson('/api/v1/observers/reports?report_type=incident');
        
        $response->assertStatus(200);
    }
}









