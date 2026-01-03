<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * 
     * Seeds are run in dependency order:
     * 1. Base structure (Roles, Users, Parties)
     * 2. Geographic hierarchy (Governorates -> Zones -> Districts)
     * 3. Elections
     * 4. Polling infrastructure (Centers -> Stations)
     * 5. People (Voters, Staff, Donors)
     * 6. Operations (Observers, Complaints, Donations, Assignments)
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting comprehensive database seeding...');
        $this->command->newLine();

        // Phase 1: Foundation
        $this->command->info('📦 Phase 1: Foundation (Roles, Users, Parties, Alliances)');
        $this->call([
            RoleSeeder::class,
            PartySeeder::class, // Moved up to allow linking users to parties
            UserSeeder::class,
            RoleAssignmentSeeder::class,      // NEW: Junction table
            AllianceSeeder::class,
        ]);
        $this->command->newLine();

        // Phase 2: Geographic Structure
        $this->command->info('🗺️  Phase 2: Geographic Structure');
        $this->call([
            GovernorateSeeder::class,
            ElectoralZoneSeeder::class,
            ZoneCommunitySeeder::class,      // NEW: Junction table
            DistrictSeeder::class,
            ZoneDistrictSeeder::class,        // NEW: Junction table
            CitySeeder::class,
            NorthLebanonSeeder::class, // Custom Seeder for North Lebanon
        ]);
        // Seed registered voter counts for zones
        \Illuminate\Support\Facades\Artisan::call('db:seed-registration-data');
        $this->command->newLine();

        // Phase 3: Elections
        $this->command->info('🗳️  Phase 3: Elections');
        $this->call([
            ElectionSeeder::class,
            ElectionPhaseSeeder::class,
        ]);
        $this->command->newLine();

        // Phase 4: Polling Infrastructure
        $this->command->info('🏢 Phase 4: Polling Infrastructure');
        $this->call([
            PollingCenterSeeder::class,
            PollingStationSeeder::class,
            BallotSeeder::class,
        ]);
        $this->command->newLine();

        // Phase 5: People (Voters, Candidates, Staff)
        $this->command->info('👥 Phase 5: People');
        $this->call([
            VoterSeeder::class,
            CandidateSeeder::class,
            CandidatePartySeeder::class,      // NEW: Junction table
            StaffSeeder::class,
        ]);
        $this->command->newLine();

        // Phase 6: Electoral Lists and Registrations
        $this->command->info('📋 Phase 6: Lists and Registrations');
        $this->call([
            ListSeeder::class,
            RegistrationSeeder::class,
        ]);
        $this->command->newLine();

        // Phase 7: Campaign Activities
        $this->command->info('📢 Phase 7: Campaign Activities');
        $this->call([
            CampaignSeeder::class,
            DonorSeeder::class,
        ]);
        $this->command->newLine();

        // Phase 8: Monitoring and Oversight
        $this->command->info('👁️  Phase 8: Monitoring and Oversight');
        $this->call([
            ObserverSeeder::class,
            // DelegateAccreditationSeeder::class, // DISABLED - table not in schema
            // VoteSimulationSeeder::class, // Replaced by specific seeders in Phase 10/11
        ]);
        $this->command->newLine();

        // Phase 9: Voter Engagement
        $this->command->info('💭 Phase 9: Voter Engagement');
        $this->call([
            VoterOpinionSeeder::class,
        ]);
        $this->command->newLine();

        // Phase 10: Voting Operations (Vote Batches, Individual Votes, and Counting)
        $this->command->info('📊 Phase 10: Voting Operations');
        $this->call([
            VoteBatchSeeder::class,
            VoteSeeder::class,
            // CountRecordSeeder::class, // Optional if we want count records
        ]);
        $this->command->newLine();

        // Phase 11: Results
        $this->command->info('📈 Phase 11: Results');
        $this->call([
            ResultSeeder::class,
        ]);
        $this->command->newLine();

        // Phase 12: Public Engagement (Debates, Media, Surveys)
        $this->command->info('🎤 Phase 12: Public Engagement');
        $this->call([
            DebateSeeder::class,
            MediaReportSeeder::class,
            TagSeeder::class,
            MediaTagSeeder::class,
            SurveySeeder::class,
        ]);
        $this->command->newLine();

        // Phase 13: Communications
        $this->command->info('📧 Phase 13: Communications');
        $this->call([
            NotificationSeeder::class,
        ]);
        $this->command->newLine();

        // Summary
        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->newLine();
        
        $this->command->table(
            ['Entity', 'Count'],
            [
                ['Users', DB::table('user')->count()],
                ['Roles', DB::table('role')->count()],
                ['Role Assignments', DB::table('role_assignment')->count()],
                ['Parties', DB::table('party')->count()],
                ['Alliances', DB::table('alliance')->count()],
                ['Party-Alliance Links', DB::table('party_alliance')->count()],
                ['Governorates', DB::table('governorate')->count()],
                ['Electoral Zones', DB::table('electoral_zone')->count()],
                ['Zone Communities', DB::table('zone_community_seat')->count()],
                ['Zone Districts', DB::table('zone_district')->count()],
                ['Districts', DB::table('district')->count()],
                ['Cities', DB::table('city')->count()],
                ['Elections', DB::table('election')->count()],
                ['Election Phases', DB::table('election_phase')->count()],
                ['Polling Centers', DB::table('polling_center')->count()],
                ['Polling Stations', DB::table('polling_station')->count()],
                ['Ballots', DB::table('ballot')->count()],
                ['Voters', DB::table('voter')->count()],
                ['Candidates', DB::table('candidate')->count()],
                ['Candidate-Party Links', DB::table('candidate_party')->count()],
                ['Electoral Lists', DB::table('list')->count()],
                ['List Candidates', DB::table('list_candidate')->count()],
                ['Staff Members', DB::table('staff')->count()],
                ['Staff Assignments', DB::table('staff_assignment')->count()],
                ['Voter Registrations', DB::table('registration')->count()],
                ['Voting Eligibility', DB::table('voting_eligibility')->count()],
                ['Campaign Materials', DB::table('campaign_material')->count()],
                ['Campaign Events', DB::table('campaign_event')->count()],
                ['Donors', DB::table('donor')->count()],
                ['Donations', DB::table('donation')->count()],
                ['Observer Missions', DB::table('observer_mission')->count()],
                ['Observer Accreditations', DB::table('observer_accreditation')->count()],
                ['Observer Reports', DB::table('observer_report')->count()],
                // ['Delegate Accreditations', DB::table('delegate_accreditation')->count()], // DISABLED - table not in schema
                ['Complaints', DB::table('complaint')->count()],
                ['Adjudications', DB::table('adjudication')->count()],
                ['Voter Opinions', DB::table('voter_opinion')->count()],
                ['Vote Batches', DB::table('vote_batch')->count()],
                ['Individual Votes', DB::table('vote')->count()],
                ['Count Records', DB::table('count_record')->count()],
                ['Count List Totals', DB::table('count_list_total')->count()],
                ['Count Candidate Totals', DB::table('count_candidate_total')->count()],
                ['Results', DB::table('result')->count()],
                ['Debates', DB::table('debate')->count()],
                ['Debate Participants', DB::table('debate_participant')->count()],
                ['Media Reports', DB::table('media_report')->count()],
                ['Surveys', DB::table('survey')->count()],
                ['Survey Results', DB::table('survey_result')->count()],
                ['Tags', DB::table('tags')->count()],
                ['Media-Tag Relationships', DB::table('media_tag')->count()],
                ['Notifications', DB::table('notification')->count()],
            ]
        );
    }
}
