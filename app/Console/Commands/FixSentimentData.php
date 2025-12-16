<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\VoterOpinion;
use App\Models\Voter;
use Illuminate\Support\Facades\Auth;
use Faker\Factory as Faker;

class FixSentimentData extends Command
{
    protected $signature = 'app:fix-sentiment-data {--party_id= : Party UUID to seed data for} {--seed : Also seed new data for voters without opinions}';

    protected $description = 'Normalize existing sentiment values and optionally seed new voter opinions';

    // Mapping from legacy values to new standard
    private array $sentimentMapping = [
        'With' => 'Strong Support',
        'with' => 'Strong Support',
        'with us' => 'Strong Support',
        'For' => 'Support',
        'for' => 'Support',
        'Leaning With' => 'Leaning',
        'leaning' => 'Leaning',
        'Neutral' => 'Undecided',
        'neutral' => 'Undecided',
        'Unknown' => 'Unknown',
        'unknown' => 'Unknown',
        'Against' => 'Opposed',
        'against' => 'Opposed',
        'Opposed' => 'Opposed',
        'opposed' => 'Opposed',
        'Strongly Against' => 'Strong Opposition',
        'strongly against' => 'Strong Opposition',
    ];

    public function handle()
    {
        $this->info('=== Sentiment Data Fix & Seed Tool ===');

        // Step 1: Normalize existing data
        $this->info('Step 1: Normalizing existing sentiment values...');
        $normalized = 0;

        foreach ($this->sentimentMapping as $old => $new) {
            $count = VoterOpinion::where('sentiment', $old)->update(['sentiment' => $new]);
            if ($count > 0) {
                $this->line("  - Converted '{$old}' -> '{$new}': {$count} records");
                $normalized += $count;
            }
        }

        $this->info("Total normalized: {$normalized} records");

        // Step 2: Seed new data if requested
        if ($this->option('seed')) {
            $partyId = $this->option('party_id');
            
            if (!$partyId) {
                $this->error('--party_id is required when using --seed');
                return 1;
            }

            $this->info('Step 2: Seeding new voter opinions...');
            $this->seedVoterOpinions($partyId);
        }

        $this->info('Done!');
        return 0;
    }

    private function seedVoterOpinions(string $partyId): void
    {
        $faker = Faker::create();

        // Get voters that don't have an opinion for this party yet
        $voters = Voter::whereDoesntHave('voterOpinions', function ($q) use ($partyId) {
            $q->where('subject_type', 'Party')
              ->where('subject_id', $partyId);
        })->limit(500)->get();

        if ($voters->isEmpty()) {
            $this->warn('No voters without opinions found. Updating existing opinions with new distribution.');
            // Fall back to updating existing
            $voters = Voter::whereHas('voterOpinions', function ($q) use ($partyId) {
                $q->where('subject_type', 'Party')
                  ->where('subject_id', $partyId);
            })->limit(500)->get();
        }

        $sentimentDistribution = [
            'Strong Support' => 20,
            'Support' => 25,
            'Leaning' => 15,
            'Undecided' => 20,
            'Opposed' => 10,
            'Strong Opposition' => 5,
            'Unknown' => 5,
        ];

        $electionId = \App\Models\Election::first()?->election_id;

        $count = 0;
        foreach ($voters as $voter) {
            $sentiment = $this->pickSentiment($sentimentDistribution);

            VoterOpinion::updateOrCreate(
                [
                    'voter_id' => $voter->voter_id,
                    'subject_type' => 'Party',
                    'subject_id' => $partyId,
                ],
                [
                    'opinion_id' => \Ramsey\Uuid\Uuid::uuid4()->toString(),
                    'election_id' => $electionId,
                    'sentiment' => $sentiment,
                    'notes' => $faker->sentence(),
                    'survey_date' => $faker->dateTimeBetween('-30 days', 'now'),
                    'recorded_by' => null,
                ]
            );
            $count++;
        }

        $this->info("Seeded/Updated {$count} voter opinions for party {$partyId}");
    }

    private function pickSentiment(array $distribution): string
    {
        $rand = rand(1, 100);
        $current = 0;

        foreach ($distribution as $sentiment => $chance) {
            $current += $chance;
            if ($rand <= $current) {
                return $sentiment;
            }
        }

        return 'Undecided';
    }
}
