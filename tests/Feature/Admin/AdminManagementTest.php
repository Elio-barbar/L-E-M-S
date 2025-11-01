<?php

namespace Tests\Feature\Admin;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\Voter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $regularUser;

    public function setUp(): void
    {
        parent::setUp();

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        Role::firstOrCreate(['name' => 'Party Manager']);

        // Create permissions
        Permission::firstOrCreate(['name' => 'manage users']);
        Permission::firstOrCreate(['name' => 'view audit logs']);

        // Create admin user
        $this->admin = User::factory()->create();
        $this->admin->assignRole('Super Admin');

        // Create regular user
        $this->regularUser = User::factory()->create();
    }

    /** @test */
    public function it_requires_authentication_for_admin_endpoints()
    {
        $response = $this->getJson('/api/v1/admin/system-health');
        
        $response->assertStatus(401);
    }

    /** @test */
    public function it_requires_super_admin_role_for_admin_endpoints()
    {
        Sanctum::actingAs($this->regularUser);

        $response = $this->getJson('/api/v1/admin/system-health');
        
        $response->assertStatus(403);
    }

    /** @test */
    public function it_retrieves_system_health_overview()
    {
        Sanctum::actingAs($this->admin);

        // Create test data
        Election::create([
            'election_id' => (string) Str::uuid(),
            'code' => 'TEST2022',
            'name' => 'Test Election',
            'election_date' => '2022-05-15',
            'type' => 'Parliamentary',
            'status' => 'Planned'
        ]);

        $response = $this->getJson('/api/v1/admin/system-health');
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'total_users',
                    'total_voters',
                    'total_candidates',
                    'active_elections',
                    'pending_complaints',
                    'system_status'
                ]
            ]);
    }

    /** @test */
    public function it_lists_users_with_pagination()
    {
        Sanctum::actingAs($this->admin);

        // Create additional users
        User::factory(15)->create();

        $response = $this->getJson('/api/v1/admin/users');
        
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
    public function it_filters_users_by_role()
    {
        Sanctum::actingAs($this->admin);

        // Create users with specific roles
        $partyManager = User::factory()->create();
        $partyManager->assignRole('Party Manager');

        $response = $this->getJson('/api/v1/admin/users?role=Party Manager');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_searches_users_by_name()
    {
        Sanctum::actingAs($this->admin);

        $user = User::factory()->create(['name' => 'John Doe Test User']);

        $response = $this->getJson('/api/v1/admin/users?search=John Doe');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_retrieves_single_user_details()
    {
        Sanctum::actingAs($this->admin);

        $user = User::factory()->create();

        $response = $this->getJson('/api/v1/admin/users/' . $user->id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'id',
                    'name',
                    'email',
                    'roles',
                    'permissions'
                ]
            ]);
    }

    /** @test */
    public function it_creates_new_user_with_valid_data()
    {
        Sanctum::actingAs($this->admin);

        $userData = [
            'name' => 'New Test User',
            'email' => 'newuser@example.com',
            'password' => 'SecureP@ssw0rd123',
            'password_confirmation' => 'SecureP@ssw0rd123'
        ];

        $response = $this->postJson('/api/v1/admin/users', $userData);
        
        $response->assertStatus(201)
            ->assertJsonPath('data.email', 'newuser@example.com');
    }

    /** @test */
    public function it_validates_required_fields_when_creating_user()
    {
        Sanctum::actingAs($this->admin);

        $response = $this->postJson('/api/v1/admin/users', []);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    /** @test */
    public function it_validates_unique_email_when_creating_user()
    {
        Sanctum::actingAs($this->admin);

        $existingUser = User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->postJson('/api/v1/admin/users', [
            'name' => 'Test User',
            'email' => 'existing@example.com',
            'password' => 'SecureP@ssw0rd123',
            'password_confirmation' => 'SecureP@ssw0rd123'
        ]);
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function it_updates_user_details()
    {
        Sanctum::actingAs($this->admin);

        $user = User::factory()->create(['name' => 'Old Name']);

        $response = $this->putJson('/api/v1/admin/users/' . $user->id, [
            'name' => 'Updated Name',
            'email' => $user->email
        ]);
        
        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Updated Name');
    }

    /** @test */
    public function it_deletes_user_successfully()
    {
        Sanctum::actingAs($this->admin);

        $user = User::factory()->create();

        $response = $this->deleteJson('/api/v1/admin/users/' . $user->id);
        
        $response->assertStatus(200);
        
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    /** @test */
    public function it_assigns_role_to_user()
    {
        Sanctum::actingAs($this->admin);

        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/admin/users/' . $user->id . '/roles', [
            'roles' => ['Party Manager']
        ]);
        
        $response->assertStatus(200);
        
        $this->assertTrue($user->fresh()->hasRole('Party Manager'));
    }

    /** @test */
    public function it_validates_role_exists_when_assigning()
    {
        Sanctum::actingAs($this->admin);

        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/admin/users/' . $user->id . '/roles', [
            'roles' => ['NonExistent Role']
        ]);
        
        $response->assertStatus(422);
    }

    /** @test */
    public function it_removes_role_from_user()
    {
        Sanctum::actingAs($this->admin);

        $user = User::factory()->create();
        $user->assignRole('Party Manager');

        $response = $this->deleteJson('/api/v1/admin/users/' . $user->id . '/roles/Party Manager');
        
        $response->assertStatus(200);
        
        $this->assertFalse($user->fresh()->hasRole('Party Manager'));
    }

    /** @test */
    public function it_lists_all_available_roles()
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/admin/roles');
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'name']
                ]
            ]);
    }

    /** @test */
    public function it_lists_all_available_permissions()
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/admin/permissions');
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'name']
                ]
            ]);
    }

    /** @test */
    public function it_retrieves_audit_logs_with_pagination()
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/admin/audit-logs');
        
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
    public function it_filters_audit_logs_by_user()
    {
        Sanctum::actingAs($this->admin);

        $user = User::factory()->create();

        $response = $this->getJson('/api/v1/admin/audit-logs?user_id=' . $user->id);
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_filters_audit_logs_by_event_type()
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/admin/audit-logs?event=created');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_filters_audit_logs_by_date_range()
    {
        Sanctum::actingAs($this->admin);

        $response = $this->getJson('/api/v1/admin/audit-logs?from=2024-01-01&to=2024-12-31');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_retrieves_role_details_with_permissions()
    {
        Sanctum::actingAs($this->admin);

        $role = Role::where('name', 'Super Admin')->first();

        $response = $this->getJson('/api/v1/admin/roles/' . $role->id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'id',
                    'name',
                    'permissions'
                ]
            ]);
    }

    /** @test */
    public function it_creates_activity_log_when_user_is_created()
    {
        Sanctum::actingAs($this->admin);

        $userData = [
            'name' => 'Activity Log Test User',
            'email' => 'activitylog@example.com',
            'password' => 'SecureP@ssw0rd123',
            'password_confirmation' => 'SecureP@ssw0rd123'
        ];

        $this->postJson('/api/v1/admin/users', $userData);
        
        // Verify activity log was created (assuming activity logging is enabled)
        $this->assertDatabaseHas('activity_log', [
            'causer_id' => $this->admin->id,
            'event' => 'created',
            'subject_type' => 'App\\Models\\User'
        ]);
    }
}
