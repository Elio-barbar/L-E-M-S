<?php

namespace Tests\Feature\Party;

use App\Models\Election;
use App\Models\ElectoralZone;
use App\Models\Party;
use App\Models\User;
use App\Models\Voter;
use App\Models\VoterOpinion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PartyDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $partyManager;
    private Party $party;
    private Election $election;
    private ElectoralZone $zone;

    public function setUp(): void
    {
        parent::setUp();

        // Create roles
        Role::firstOrCreate(['name' => 'Party Manager']);
        Role::firstOrCreate(['name' => 'Party Delegate']);

        // Create party
        $this->party = Party::create([
            'party_id' => (string) Str::uuid(),
            'name' => 'Test Party',
            'abbreviation' => 'TP'
        ]);

        // Create election
        $this->election = Election::create([
            'election_id' => (string) Str::uuid(),
            'code' => 'LEB2022',
            'name' => '2022 Lebanese Parliamentary Elections',
            'election_date' => '2022-05-15',
            'type' => 'Parliamentary',
            'status' => 'Active'
        ]);

        // Create electoral zone
        $this->zone = ElectoralZone::create([
            'zone_id' => (string) Str::uuid(),
            'code' => 'BEI1',
            'name_ar' => 'بيروت الأولى',
            'name_en' => 'Beirut I',
            'seats_total' => 11
        ]);

        // Create party manager user
        $this->partyManager = User::factory()->create([
            'party_id' => $this->party->party_id
        ]);
        $this->partyManager->assignRole('Party Manager');
    }

    /** @test */
    public function it_requires_authentication_to_access_dashboard()
    {
        $response = $this->getJson('/api/v1/party/dashboard?election_id=' . $this->election->election_id);
        
        $response->assertStatus(401);
    }

    /** @test */
    public function it_requires_party_role_to_access_dashboard()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->getJson('/api/v1/party/dashboard?election_id=' . $this->election->election_id);
        
        $response->assertStatus(403);
    }

    /** @test */
    public function it_retrieves_dashboard_overview_successfully()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/dashboard?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'election' => ['id', 'name', 'date', 'status'],
                    'sentiment',
                    'demographics',
                    'turnout'
                ]
            ]);
    }

    /** @test */
    public function it_validates_required_election_id_for_dashboard()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/dashboard');
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['election_id']);
    }

    /** @test */
    public function it_retrieves_sentiment_summary_successfully()
    {
        Sanctum::actingAs($this->partyManager);

        // Create sample voter opinions
        $voters = Voter::factory(10)->create();
        foreach ($voters as $index => $voter) {
            VoterOpinion::create([
                'opinion_id' => (string) Str::uuid(),
                'voter_id' => $voter->voter_id,
                'election_id' => $this->election->election_id,
                'subject_type' => 'Party',
                'subject_id' => $this->party->party_id,
                'sentiment' => $index < 6 ? 'With' : ($index < 9 ? 'Neutral' : 'Against'),
                'notes' => 'Test opinion',
                'survey_date' => now(),
                'recorded_by' => $this->partyManager->id
            ]);
        }

        $response = $this->getJson('/api/v1/party/sentiment/summary?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'positive',
                    'neutral',
                    'negative',
                    'total_recorded'
                ]
            ]);
    }

    /** @test */
    public function it_retrieves_sentiment_trends_with_default_days()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/sentiment/trends?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_sentiment_trends_with_custom_days()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/sentiment/trends?election_id=' . $this->election->election_id . '&days=7');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_validates_days_parameter_for_sentiment_trends()
    {
        Sanctum::actingAs($this->partyManager);

        // Test exceeding max days
        $response = $this->getJson('/api/v1/party/sentiment/trends?election_id=' . $this->election->election_id . '&days=100');
        
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['days']);
    }

    /** @test */
    public function it_retrieves_sentiment_by_electoral_zone()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/sentiment/zones?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_sentiment_by_delegate_performance()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/sentiment/delegates?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_follow_up_priority_list()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/follow-ups?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_filters_follow_ups_by_zone()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/follow-ups?election_id=' . $this->election->election_id . '&zone_id=' . $this->zone->zone_id);
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_retrieves_demographics_summary()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/demographics?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'total_voters',
                    'gender_breakdown',
                    'age_breakdown',
                    'religion_breakdown'
                ]
            ]);
    }

    /** @test */
    public function it_retrieves_demographics_by_zone()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/demographics/zones?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_age_distribution_with_sentiment()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/demographics/age?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_gender_analysis_with_sentiment()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/demographics/gender?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_religion_analysis_with_sentiment()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/demographics/religion?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_target_demographics_for_campaign()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/demographics/targets?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_overall_turnout_statistics()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/turnout?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'election_id',
                    'election_name',
                    'eligible_voters',
                    'votes_cast',
                    'turnout_rate',
                    'votes_remaining'
                ]
            ]);
    }

    /** @test */
    public function it_retrieves_turnout_by_electoral_zone()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/turnout/zones?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_hourly_turnout_trends()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/turnout/hourly?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_turnout_by_polling_station()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/turnout/stations?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_retrieves_low_turnout_areas_with_default_threshold()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/turnout/low-areas?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_low_turnout_areas_with_custom_threshold()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/turnout/low-areas?election_id=' . $this->election->election_id . '&threshold=35.0');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_retrieves_mobilization_targets()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/turnout/mobilization?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data'
            ]);
    }

    /** @test */
    public function it_retrieves_turnout_comparison_with_previous_elections()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/turnout/comparison?election_id=' . $this->election->election_id);
        
        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'current_election',
                    'historical_elections',
                    'trend'
                ]
            ]);
    }

    /** @test */
    public function it_returns_501_for_export_functionality()
    {
        Sanctum::actingAs($this->partyManager);

        $response = $this->getJson('/api/v1/party/export?election_id=' . $this->election->election_id);
        
        $response->assertStatus(501)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Export functionality coming soon');
    }
}
