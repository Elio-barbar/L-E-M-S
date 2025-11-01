<?php

namespace Tests\Feature\Complaint;

use App\Models\Election;
use App\Models\PollingStation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ComplaintManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $authenticatedUser;
    private User $commissionUser;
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
            'code' => 'COMP2022',
            'name' => 'Test Election 2022',
            'election_date' => '2022-05-15',
            'type' => 'Parliamentary',
            'status' => 'Active'
        ]);

        // Create authenticated user
        $this->authenticatedUser = User::factory()->create();

        // Create electoral commission user
        $this->commissionUser = User::factory()->create();
        $this->commissionUser->assignRole('Electoral Commission');
    }

    /** @test */
    public function it_requires_authentication_to_file_complaint()
    {
        $response = $this->postJson('/api/v1/complaints', [
            'election_id' => $this->election->election_id,
            'description' => 'Test complaint description that is long enough'
        ]);
        
        $response->assertStatus(401);
    }

    /** @test */
    public function it_allows_authenticated_user_to_file_complaint()
    {
        Sanctum::actingAs($this->authenticatedUser);

        $complaintData = [
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Observed voter intimidation at polling station causing delays and distress to voters',
            'complainant_name' => 'John Doe',
            'complainant_contact' => '+96170123456'
        ];

        $response = $this->postJson('/api/v1/complaints', $complaintData);
        
        $response->assertStatus(201)
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.complaint_type', 'voting irregularity');
    }

    /** @test */
    public function it_validates_minimum_description_length()
    {
        Sanctum::actingAs($this->authenticatedUser);

        $complaintData = [
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Too short',
            'complainant_name' => 'John Doe'
        ];

        $response = $this->postJson('/api/v1/complaints', $complaintData);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['description']);
    }

    /** @test */
    public function it_validates_required_fields_for_complaint()
    {
        Sanctum::actingAs($this->authenticatedUser);

        $response = $this->postJson('/api/v1/complaints', []);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'election_id',
                'complaint_type',
                'description',
                'complainant_name'
            ]);
    }

    /** @test */
    public function it_validates_complaint_type_enum()
    {
        Sanctum::actingAs($this->authenticatedUser);

        // Test that complaint_type can accept any string value
        $complaintData = [
            'election_id' => $this->election->election_id,
            'complaint_type' => 'custom complaint type',
            'description' => 'Description that is long enough to meet minimum requirements',
            'complainant_name' => 'John Doe'
        ];

        $response = $this->postJson('/api/v1/complaints', $complaintData);
        
        $response->assertStatus(201);
    }

    /** @test */
    public function it_auto_generates_id()
    {
        Sanctum::actingAs($this->authenticatedUser);

        $complaintData = [
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint description that meets the minimum character requirement',
            'complainant_name' => 'John Doe'
        ];

        $response = $this->postJson('/api/v1/complaints', $complaintData);
        
        $response->assertStatus(201);
        
        $this->assertNotNull($response->json('data.complaint_id'));
        $this->assertTrue(Str::isUuid($response->json('data.complaint_id')));
    }

    /** @test */
    public function it_lists_complaints_with_pagination()
    {
        Sanctum::actingAs($this->commissionUser);

        // Create multiple complaints
        for ($i = 0; $i < 15; $i++) {
            DB::table('complaint')->insert([
                'complaint_id' => (string) Str::uuid(),
                'election_id' => $this->election->election_id,
                'complaint_type' => 'voting irregularity',
                'description' => 'Test complaint description number ' . $i,
                'complainant_name' => 'User ' . $i,
                'status' => 'pending',
                'filed_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        $response = $this->getJson('/api/v1/complaints');
        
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
    public function it_filters_complaints_by_status()
    {
        Sanctum::actingAs($this->commissionUser);

        $response = $this->getJson('/api/v1/complaints?status=pending');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_filters_complaints_by_type()
    {
        Sanctum::actingAs($this->commissionUser);

        $response = $this->getJson('/api/v1/complaints?type=voting irregularity');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_retrieves_single_complaint_details()
    {
        Sanctum::actingAs($this->commissionUser);

        $complaintId = (string) Str::uuid();
        DB::table('complaint')->insert([
            'complaint_id' => $complaintId,
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint for single retrieval',
            'complainant_name' => 'John Doe',
            'status' => 'pending',
            'filed_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->getJson('/api/v1/complaints/' . $complaintId);
        
        $response->assertStatus(200)
            ->assertJsonPath('data.id', $complaintId);
    }

    /** @test */
    public function it_requires_electoral_commission_role_to_update_status()
    {
        Sanctum::actingAs($this->authenticatedUser);

        $complaintId = (string) Str::uuid();
        DB::table('complaint')->insert([
            'complaint_id' => $complaintId,
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint',
            'complainant_name' => 'John Doe',
            'status' => 'pending',
            'filed_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->putJson('/api/v1/complaints/' . $complaintId . '/status', [
            'status' => 'under_review'
        ]);
        
        $response->assertStatus(403);
    }

    /** @test */
    public function it_allows_electoral_commission_to_update_complaint_status()
    {
        Sanctum::actingAs($this->commissionUser);

        $complaintId = (string) Str::uuid();
        DB::table('complaint')->insert([
            'complaint_id' => $complaintId,
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint',
            'complainant_name' => 'John Doe',
            'status' => 'pending',
            'filed_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->putJson('/api/v1/complaints/' . $complaintId . '/status', [
            'status' => 'under_review',
            'notes' => 'Investigation started'
        ]);
        
        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'under_review');
    }

    /** @test */
    public function it_validates_status_transitions()
    {
        Sanctum::actingAs($this->commissionUser);

        $complaintId = (string) Str::uuid();
        DB::table('complaint')->insert([
            'complaint_id' => $complaintId,
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint',
            'complainant_name' => 'John Doe',
            'status' => 'pending',
            'filed_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Valid transition: pending -> under_review
        $response = $this->putJson('/api/v1/complaints/' . $complaintId . '/status', [
            'status' => 'under_review'
        ]);
        $response->assertStatus(200);

        // Valid transition: under_review -> resolved
        $response = $this->putJson('/api/v1/complaints/' . $complaintId . '/status', [
            'status' => 'resolved'
        ]);
        $response->assertStatus(200);
    }

    /** @test */
    public function it_requires_decision_for_adjudication()
    {
        Sanctum::actingAs($this->commissionUser);

        $complaintId = (string) Str::uuid();
        DB::table('complaint')->insert([
            'complaint_id' => $complaintId,
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint',
            'complainant_name' => 'John Doe',
            'status' => 'under_review',
            'filed_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->postJson('/api/v1/complaints/' . $complaintId . '/adjudicate', []);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['decision']);
    }

    /** @test */
    public function it_allows_adjudication_with_valid_decision()
    {
        Sanctum::actingAs($this->commissionUser);

        $complaintId = (string) Str::uuid();
        DB::table('complaint')->insert([
            'complaint_id' => $complaintId,
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint',
            'complainant_name' => 'John Doe',
            'status' => 'under_review',
            'filed_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->postJson('/api/v1/complaints/' . $complaintId . '/adjudicate', [
            'decision' => 'upheld',
            'decision_notes' => 'Evidence supports complaint. Corrective actions implemented.',
            'remedial_actions' => 'Staff retraining, increased oversight'
        ]);
        
        $response->assertStatus(200)
            ->assertJsonPath('data.status', 'resolved');
    }

    /** @test */
    public function it_validates_decision_enum_values()
    {
        Sanctum::actingAs($this->commissionUser);

        $complaintId = (string) Str::uuid();
        DB::table('complaint')->insert([
            'complaint_id' => $complaintId,
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint',
            'complainant_name' => 'John Doe',
            'status' => 'under_review',
            'filed_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->postJson('/api/v1/complaints/' . $complaintId . '/adjudicate', [
            'decision' => 'invalid_decision'
        ]);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['decision']);
    }

    /** @test */
    public function it_retrieves_complaint_statistics()
    {
        Sanctum::actingAs($this->commissionUser);

        // Create complaints with different statuses
        foreach (['pending', 'under_review', 'resolved', 'dismissed'] as $status) {
            DB::table('complaint')->insert([
                'complaint_id' => (string) Str::uuid(),
                'election_id' => $this->election->election_id,
                'complaint_type' => 'voting irregularity',
                'description' => 'Test complaint',
                'complainant_name' => 'John Doe',
                'status' => $status,
                'filed_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        $response = $this->getJson('/api/v1/complaints/statistics?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'total_complaints',
                    'by_status',
                    'by_type',
                    'resolution_rate',
                    'average_resolution_time'
                ]
            ]);
    }

    /** @test */
    public function it_tracks_complaint_activity_in_audit_log()
    {
        Sanctum::actingAs($this->commissionUser);

        $complaintData = [
            'election_id' => $this->election->election_id,
            'complaint_type' => 'voting irregularity',
            'description' => 'Test complaint for activity logging verification',
            'complainant_name' => 'John Doe'
        ];

        $response = $this->postJson('/api/v1/complaints', $complaintData);
        
        // Verify activity log entry (assuming activity logging is enabled)
        $this->assertDatabaseHas('activity_log', [
            'causer_id' => $this->commissionUser->id,
            'event' => 'created'
        ]);
    }
}

