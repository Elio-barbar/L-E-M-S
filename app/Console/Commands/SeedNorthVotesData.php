<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\ElectoralZone;
use App\Models\District;
use App\Models\City;
use App\Models\Voter;
use App\Models\VoterOpinion;
use App\Models\PollingCenter;
use App\Models\PollingStation;
use App\Models\VoteBatch;
use App\Models\Vote;
use App\Models\Ballot;
use App\Models\ListEntity;
use App\Models\Election;
use App\Models\Party;

class SeedNorthVotesData extends Command
{
    protected $signature = 'app:seed-north-votes 
                            {--zone= : Zone name filter (e.g., "Akkar")}
                            {--party= : Party ID to link voter opinions to}
                            {--voters=50 : Number of voters to seed per district}
                            {--votes=100 : Number of votes to seed per station}
                            {--opinions=80 : Percentage of voters to create opinions for (0-100)}
                            {--debug : Show debug info}';

    protected $description = 'Seed voters, polling infrastructure, and votes for North zones (especially Akkar) with proper city-level granularity';

    public function handle()
    {
        $zoneFilter = $this->option('zone') ?? 'North';
        $partyId = $this->option('party');
        $votersPerDistrict = (int) $this->option('voters');
        $votesPerStation = (int) $this->option('votes');
        $opinionPercent = (int) $this->option('opinions');
        $debug = $this->option('debug');

        // Get parties for opinion seeding
        $parties = $partyId ? Party::where('party_id', $partyId)->get() : Party::all();
        if ($parties->isEmpty()) {
            $this->error('No parties found. Please create parties first.');
            return 1;
        }
        $this->info('Using ' . $parties->count() . ' parties for voter opinions');

        $this->info("=== Seeding North Zone Votes Data ===");
        $this->info("Zone filter: $zoneFilter");

        // Step 1: Find North zones
        $zones = ElectoralZone::where('name_en', 'like', "%$zoneFilter%")->get();
        
        if ($zones->isEmpty()) {
            $this->error("No zones found matching '$zoneFilter'");
            $this->info("Available zones:");
            ElectoralZone::all()->each(fn($z) => $this->line("  - {$z->name_en}"));
            return 1;
        }

        $this->info("Found " . $zones->count() . " zones:");
        foreach ($zones as $zone) {
            $this->line("  - {$zone->name_en} (zone_id: {$zone->zone_id})");
        }

        // Get or create election
        $election = Election::first();
        if (!$election) {
            $this->error("No election found. Please create an election first.");
            return 1;
        }

        // Get or create ballot
        $ballot = Ballot::first();
        if (!$ballot) {
            $this->warn("No ballot found, creating default...");
            $ballot = Ballot::create([
                'ballot_id' => (string) Str::uuid(),
                'election_id' => $election->election_id,
                'ballot_type' => 'General',
                'zone_id' => $zones->first()->zone_id,
            ]);
        }

        // Step 2: For each zone, process districts
        foreach ($zones as $zone) {
            $this->newLine();
            $this->info("Processing zone: {$zone->name_en}");

            // Get districts linked to this zone
            $districts = $zone->districts;

            if ($districts->isEmpty()) {
                $this->warn("  No districts linked to zone. Checking zone_district table...");
                
                // Check if zone_district entries exist
                $zoneDistrictCount = DB::table('zone_district')->where('zone_id', $zone->zone_id)->count();
                $this->line("  zone_district entries: $zoneDistrictCount");
                
                if ($zoneDistrictCount === 0) {
                    // Try to link districts by zone name pattern
                    $this->warn("  Attempting to auto-link districts...");
                    $this->linkDistrictsToZone($zone);
                    $districts = $zone->districts()->get();
                }
            }

            $this->info("  Districts in zone: " . $districts->count());

            foreach ($districts as $district) {
                $this->processDistrict($district, $zone, $election, $ballot, $votersPerDistrict, $votesPerStation, $opinionPercent, $parties, $debug);
            }
        }

        // Step 3: Show summary
        $this->newLine();
        $this->info("=== Summary ===");
        $this->table(
            ['Metric', 'Count'],
            [
                ['Zones processed', $zones->count()],
                ['Total Voters', Voter::count()],
                ['Total Votes', Vote::count()],
                ['Voter Opinions', VoterOpinion::count()],
                ['Polling Centers', PollingCenter::count()],
                ['Polling Stations', PollingStation::count()],
            ]
        );

        $this->info("Done!");
        return 0;
    }

    private function linkDistrictsToZone(ElectoralZone $zone): void
    {
        // Map zone names to likely district patterns
        $patterns = [
            'Akkar' => ['akkar', 'عكار'],
            'Tripoli' => ['tripoli', 'trablous', 'طرابلس'],
            'Batroun' => ['batroun', 'batrun', 'البترون'],
            'Koura' => ['koura', 'الكورة'],
            'Zgharta' => ['zgharta', 'زغرتا'],
            'Bcharre' => ['bcharre', 'bsharri', 'بشري'],
            'Minieh' => ['minieh', 'المنية'],
            'Danniyeh' => ['danniyeh', 'الضنية'],
        ];

        foreach ($patterns as $keyword => $searchTerms) {
            if (stripos($zone->name_en, $keyword) !== false) {
                foreach ($searchTerms as $term) {
                    $districts = District::where('name_en', 'like', "%$term%")
                        ->orWhere('name_ar', 'like', "%$term%")
                        ->get();
                    
                    foreach ($districts as $district) {
                        // Check if already linked
                        $exists = DB::table('zone_district')
                            ->where('zone_id', $zone->zone_id)
                            ->where('district_id', $district->district_id)
                            ->exists();
                        
                        if (!$exists) {
                            DB::table('zone_district')->insert([
                                'zone_id' => $zone->zone_id,
                                'district_id' => $district->district_id,
                            ]);
                            $this->line("    Linked district: {$district->name_en}");
                        }
                    }
                }
            }
        }
    }

    private function processDistrict(
        District $district, 
        ElectoralZone $zone, 
        Election $election,
        Ballot $ballot,
        int $votersPerDistrict,
        int $votesPerStation,
        int $opinionPercent,
        $parties,
        bool $debug
    ): void {
        $this->line("  Processing district: {$district->name_en}");

        // Get cities in this district
        $cities = $district->cities;
        $this->line("    Cities: " . $cities->count());

        // Create/get polling centers (one per city or one per district if no cities)
        $centers = $this->ensurePollingCenters($district, $cities);
        $this->line("    Polling Centers: " . $centers->count());

        // Create/get polling stations (2 per center)
        $stations = $this->ensurePollingStations($centers);
        $this->line("    Polling Stations: " . $stations->count());

        // Create voters for this district
        $voters = $this->seedVoters($district, $votersPerDistrict);
        $this->line("    Voters seeded: " . count($voters));

        // Get lists for this zone
        $lists = ListEntity::where('zone_id', $zone->zone_id)->get();
        if ($lists->isEmpty()) {
            $this->warn("    No lists found for zone. Creating sample list...");
            $lists = collect([$this->createSampleList($zone, $election)]);
        }

        // Seed votes across stations
        $voteCount = $this->seedVotes($stations, $voters, $lists, $ballot, $votesPerStation);
        $this->line("    Votes seeded: $voteCount");

        // Seed voter opinions for this district's voters
        $opinionCount = $this->seedVoterOpinions($voters, $parties, $election, $opinionPercent);
        $this->line("    Voter opinions seeded: $opinionCount");
    }

    private function ensurePollingCenters(District $district, $cities): \Illuminate\Support\Collection
    {
        $centers = collect();

        if ($cities->isEmpty()) {
            // Create one center for the whole district
            $center = PollingCenter::firstOrCreate(
                ['district_id' => $district->district_id, 'code' => "PC-{$district->code}-01"],
                [
                    'center_id' => (string) Str::uuid(),
                    'name' => "{$district->name_en} Main Polling Center",
                    'type' => 'Local',
                    'capacity' => 500,
                ]
            );
            $centers->push($center);
        } else {
            // Create one center per city
            $cityIndex = 1;
            foreach ($cities as $city) {
                $code = "PC-{$district->code}-" . str_pad($cityIndex++, 2, '0', STR_PAD_LEFT);
                $center = PollingCenter::firstOrCreate(
                    ['district_id' => $district->district_id, 'code' => $code],
                    [
                        'center_id' => (string) Str::uuid(),
                        'name' => "{$city->name_en} Polling Center",
                        'type' => 'Local',
                        'capacity' => 300,
                    ]
                );
                $centers->push($center);
            }
        }

        return $centers;
    }

    private function ensurePollingStations($centers): \Illuminate\Support\Collection
    {
        $stations = collect();

        foreach ($centers as $center) {
            // Create 2 stations per center
            for ($i = 1; $i <= 2; $i++) {
                $station = PollingStation::firstOrCreate(
                    ['center_id' => $center->center_id, 'station_no' => $i],
                    [
                        'station_id' => (string) Str::uuid(),
                        'code' => "{$center->code}-S{$i}",
                        'capacity' => 150,
                        'accessibility' => $i === 1, // First station is accessible
                    ]
                );
                $stations->push($station);
            }
        }

        return $stations;
    }

    private function seedVoters(District $district, int $count): array
    {
        $voters = [];
        $firstNames = ['Ahmad', 'Mohammad', 'Ali', 'Hassan', 'Hussein', 'Omar', 'Yusuf', 'Khalid', 'Fatima', 'Aisha', 'Maryam', 'Zainab', 'Sara', 'Nour', 'Layla', 'Reem'];
        $lastNames = ['Fares', 'Abboud', 'Hayek', 'Khalil', 'Khoury', 'Nassar', 'Salem', 'Haddad', 'Hamdan', 'Assaf', 'Saad', 'Hanna', 'Youssef', 'Mansour', 'Azar'];
        $religions = ['Maronite', 'Sunni', 'Shia', 'Greek Orthodox', 'Druze', 'Greek Catholic'];
        $genders = ['M', 'F'];

        for ($i = 0; $i < $count; $i++) {
            $gender = $genders[array_rand($genders)];
            $firstName = $firstNames[array_rand($firstNames)];
            $lastName = $lastNames[array_rand($lastNames)];
            
            $voter = Voter::create([
                'voter_id' => (string) Str::uuid(),
                'national_id' => 'NID' . str_pad(mt_rand(1, 999999999), 9, '0', STR_PAD_LEFT),
                'first_name_en' => $firstName,
                'middle_name_en' => $firstNames[array_rand($firstNames)],
                'last_name_en' => $lastName,
                'first_name_ar' => $firstName, // Simplified - would need Arabic names
                'middle_name_ar' => null,
                'last_name_ar' => $lastName,
                'dob' => now()->subYears(rand(18, 80))->subDays(rand(1, 365)),
                'gender' => $gender,
                'religion_community' => $religions[array_rand($religions)],
                'domicile_district_id' => $district->district_id,
                'disability' => rand(1, 20) === 1, // 5% chance
                'preferred_lang' => rand(1, 2) === 1 ? 'en' : 'ar',
            ]);

            $voters[] = $voter;
        }

        return $voters;
    }

    private function createSampleList(ElectoralZone $zone, Election $election): ListEntity
    {
        return ListEntity::create([
            'list_id' => (string) Str::uuid(),
            'election_id' => $election->election_id,
            'zone_id' => $zone->zone_id,
            'name' => "List for {$zone->name_en}",
            'list_no' => rand(1, 99),
            'slogan' => 'For a better future',
            'status' => 'Approved',
        ]);
    }

    private function seedVotes($stations, array $voters, $lists, Ballot $ballot, int $votesPerStation): int
    {
        $totalVotes = 0;
        $voterIndex = 0;

        foreach ($stations as $station) {
            // Create a vote batch for this station
            $batch = VoteBatch::firstOrCreate(
                ['station_id' => $station->station_id, 'ballot_id' => $ballot->ballot_id, 'batch_no' => 1],
                [
                    'batch_id' => (string) Str::uuid(),
                    'opened_ts' => now()->subHours(8),
                    'closed_ts' => null,
                    'sealed_bag_no' => 'BAG-' . strtoupper(Str::random(6)),
                ]
            );

            // Seed votes
            $votesToCreate = min($votesPerStation, count($voters));
            for ($i = 0; $i < $votesToCreate; $i++) {
                // Get a voter (cycling through available voters)
                $voter = $voters[$voterIndex % count($voters)];
                $voterIndex++;

                // Pick a random list
                $list = $lists->random();

                // Check if vote already exists for this voter
                $existingVote = Vote::where('voter_id', $voter->voter_id)->first();
                if ($existingVote) {
                    continue; // Skip - voter already voted
                }

                Vote::create([
                    'vote_id' => (string) Str::uuid(),
                    'batch_id' => $batch->batch_id,
                    'ballot_id' => $ballot->ballot_id,
                    'voter_id' => $voter->voter_id,
                    'list_id' => $list->list_id,
                    'preferential_candidate_id' => null, // Can be set later
                    'recorded_ts' => now()->subHours(rand(1, 8))->subMinutes(rand(1, 59)),
                    'is_valid' => rand(1, 50) !== 1, // 2% invalid
                    'invalid_reason' => null,
                ]);

                $totalVotes++;
            }
        }

        return $totalVotes;
    }

    /**
     * Seed voter opinions for voters with realistic sentiment distribution
     */
    private function seedVoterOpinions(array $voters, $parties, Election $election, int $opinionPercent): int
    {
        $opinionCount = 0;
        
        // Sentiment distribution (weighted for realism)
        $sentiments = [
            'Strong Support' => 15,
            'Support' => 25,
            'Leaning' => 20,
            'Undecided' => 20,
            'Unknown' => 5,
            'Opposed' => 10,
            'Strong Opposition' => 5,
        ];

        // Build weighted array
        $sentimentPool = [];
        foreach ($sentiments as $sentiment => $weight) {
            for ($i = 0; $i < $weight; $i++) {
                $sentimentPool[] = $sentiment;
            }
        }

        foreach ($voters as $voter) {
            // Only create opinions for opinionPercent of voters
            if (rand(1, 100) > $opinionPercent) {
                continue;
            }

            // Each voter gets opinion for 1-3 parties randomly
            $partiesToRate = $parties->random(min(rand(1, 3), $parties->count()));
            
            foreach ($partiesToRate as $party) {
                // Check if opinion already exists
                $exists = VoterOpinion::where('voter_id', $voter->voter_id)
                    ->where('subject_type', 'Party')
                    ->where('subject_id', $party->party_id)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $sentiment = $sentimentPool[array_rand($sentimentPool)];
                
                VoterOpinion::create([
                    'opinion_id' => (string) Str::uuid(),
                    'voter_id' => $voter->voter_id,
                    'election_id' => $election->election_id,
                    'subject_type' => 'Party',
                    'subject_id' => $party->party_id,
                    'sentiment' => $sentiment,
                    'survey_date' => now()->subDays(rand(0, 30)),
                    'notes' => $this->generateOpinionNote($sentiment),
                    'recorded_by' => null, // Will be set when there are delegates
                ]);

                $opinionCount++;
            }
        }

        return $opinionCount;
    }

    /**
     * Generate realistic notes for voter opinions
     */
    private function generateOpinionNote(string $sentiment): ?string
    {
        $notes = [
            'Strong Support' => [
                'Long-time supporter, very enthusiastic',
                'Family tradition to support this party',
                'Will help with campaigning',
                'Requested yard sign',
            ],
            'Support' => [
                'Generally positive, likes party platform',
                'Satisfied with local representative',
                'Prefers party economic policy',
                null,
            ],
            'Leaning' => [
                'Considering, wants more information',
                'Liked the candidate speech',
                'Neighbor recommended the party',
                null,
            ],
            'Undecided' => [
                'Still comparing options',
                'Wants to see debates first',
                'New to the area',
                'Disappointed with all options',
                null,
            ],
            'Unknown' => [
                'Not available for discussion',
                'Refused to answer',
                null,
            ],
            'Opposed' => [
                'Disagrees with party stance on key issue',
                'Had bad experience with local office',
                null,
            ],
            'Strong Opposition' => [
                'Strongly disagrees with party ideology',
                'Active supporter of opposition',
                null,
            ],
        ];

        $pool = $notes[$sentiment] ?? [null];
        return $pool[array_rand($pool)];
    }
}
