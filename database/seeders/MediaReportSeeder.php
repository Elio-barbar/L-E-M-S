<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class MediaReportSeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Creates media coverage reports for elections.
     */
    public function run(): void
    {
        // Get all elections
        $elections = DB::table('election')->get();
        
        if ($elections->count() === 0) {
            $this->command->error('Elections must be seeded first!');
            return;
        }

        $reportCount = 0;

        // Lebanese and international media outlets
        $outlets = [
            'Al-Akhbar',
            'An-Nahar',
            'L\'Orient-Le Jour',
            'The Daily Star Lebanon',
            'Al Jadeed News',
            'LBCI News',
            'MTV Lebanon News',
            'Al-Joumhouria',
            'Al-Liwa',
            'Reuters Middle East',
            'BBC Arabic',
            'Al Jazeera',
            'France 24 Arabic',
            'Beirut Today',
            'Megaphone News',
        ];

        // Headlines templates
        $headlineTemplates = [
            'positive' => [
                'High Voter Turnout Expected in %s Elections',
                'Election Campaign Sees Record Peaceful Rallies',
                'Candidates Pledge Transparency and Reform',
                'Youth Engagement Surges in Electoral Process',
                'International Observers Praise Election Preparations',
                'Technology Enhances Voter Registration Process',
                'Debates Foster Democratic Discourse',
            ],
            'neutral' => [
                'Election Commission Announces Final Candidate List',
                '%s Polling Stations Ready for Election Day',
                'Campaign Finance Reports Published',
                'Electoral Zones Finalized for Upcoming Vote',
                'Voter Registration Period Closes',
                'Election Security Measures Outlined',
                'Candidates Present Policy Platforms',
            ],
            'negative' => [
                'Allegations of Campaign Finance Violations Surface',
                'Voter Concerns Over Electoral System Integrity',
                'Low Youth Registration Raises Questions',
                'Campaign Period Marred by Complaints',
                'Economic Crisis Overshadows Election Campaign',
                'Questions Raised About Voter List Accuracy',
                'Political Tensions Rise During Campaign',
            ],
        ];

        // Tags for categorization
        $tagGroups = [
            ['politics', 'elections', 'democracy', 'voting'],
            ['economy', 'reform', 'corruption', 'transparency'],
            ['candidates', 'campaigns', 'debates', 'rallies'],
            ['youth', 'civil-society', 'activism'],
            ['security', 'monitoring', 'observers'],
            ['beirut', 'mount-lebanon', 'north-lebanon', 'south-lebanon'],
            ['sectarianism', 'national-unity', 'reforms'],
            ['international', 'UN', 'EU', 'observers'],
        ];

        foreach ($elections as $election) {
            // For PARL-2022: 60 reports (past coverage)
            // For MUNI-2024: 30 reports (ongoing coverage)
            $isPastElection = $election->code === 'PARL-2022';
            $reportNum = $isPastElection ? 60 : 30;

            // Determine coverage period
            if ($isPastElection) {
                $startDate = Carbon::create(2022, 2, 1);
                $endDate = Carbon::create(2022, 5, 20);
            } else {
                $startDate = Carbon::create(2024, 2, 1);
                $endDate = now();
            }

            // Generate sentiment distribution
            // Past election: More negative coverage (economic crisis)
            // Current: Mix of neutral and negative
            $sentimentWeights = $isPastElection 
                ? ['Pos' => 15, 'Neu' => 35, 'Neg' => 50]
                : ['Pos' => 20, 'Neu' => 50, 'Neg' => 30];

            for ($i = 0; $i < $reportNum; $i++) {
                $sentiment = $this->weightedRandom($sentimentWeights);
                
                // Select headline template based on sentiment
                $headlineKey = $sentiment === 'Pos' ? 'positive' 
                    : ($sentiment === 'Neg' ? 'negative' : 'neutral');
                $headline = $headlineTemplates[$headlineKey][array_rand($headlineTemplates[$headlineKey])];
                
                // Replace placeholders in headline
                $headline = str_replace('%s', rand(100, 500), $headline);

                $outlet = $outlets[array_rand($outlets)];
                $publishDate = Carbon::createFromTimestamp(
                    rand($startDate->timestamp, $endDate->timestamp)
                );

                // Generate tags (store for later if tags table is created)
                $tags = $tagGroups[array_rand($tagGroups)];
                shuffle($tags);
                $selectedTags = array_slice($tags, 0, rand(2, 3));

                // Add election-specific tag
                $selectedTags[] = $election->code;

                // UPDATED: Removed tags_json field (normalized to media_tag junction table, but tags table doesn't exist yet)
                DB::table('media_report')->insert([
                    'media_id' => Str::uuid(),
                    'election_id' => $election->election_id,
                    'outlet_name' => $outlet,
                    'headline' => $headline,
                    'url' => 'https://' . strtolower(str_replace(' ', '', $outlet)) . '.com/article-' . rand(10000, 99999),
                    'publish_ts' => $publishDate,
                    'sentiment' => $sentiment,
                ]);

                $reportCount++;
            }
        }

        $this->command->info("Media reports seeded successfully! Total: {$reportCount}");
    }

    /**
     * Weighted random selection
     */
    private function weightedRandom(array $weights): string
    {
        $rand = rand(1, array_sum($weights));
        $sum = 0;
        
        foreach ($weights as $key => $weight) {
            $sum += $weight;
            if ($rand <= $sum) {
                return $key;
            }
        }
        
        return array_key_first($weights);
    }
}
