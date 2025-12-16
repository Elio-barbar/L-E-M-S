<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use App\Models\Voter;
use App\Models\VoterOpinion;
use App\Models\Election;
use App\Models\Party;

class SeedOpinionsForExistingVoters extends Command
{
    protected $signature = 'app:seed-opinions 
                            {--party= : Party ID to seed opinions for}
                            {--zone= : Zone ID to target voters}
                            {--district= : District ID to target voters}
                            {--percent=80 : Percentage of voters to create opinions for}';

    protected $description = 'Seed varied voter opinions for existing voters for a specific party';

    public function handle()
    {
        $partyId = $this->option('party');
        $zoneId = $this->option('zone');
        $districtId = $this->option('district');
        $percent = (int) $this->option('percent');

        // Get party
        if ($partyId) {
            $party = Party::find($partyId);
        } else {
            $party = Party::first();
        }
        
        if (!$party) {
            $this->error('No party found');
            return 1;
        }
        $this->info("Using party: {$party->name}");

        // Get election
        $election = Election::first();
        if (!$election) {
            $this->error('No election found');
            return 1;
        }

        // Build voter query
        $query = Voter::query();
        
        if ($districtId) {
            $query->where('domicile_district_id', $districtId);
        } elseif ($zoneId) {
            $query->whereHas('district.electoralZones', function($q) use ($zoneId) {
                $q->where('electoral_zone.zone_id', $zoneId);
            });
        }

        $voters = $query->get();
        $this->info("Found {$voters->count()} voters");

        // Sentiment distribution
        $sentiments = [
            'Strong Support' => 15,
            'Support' => 25,
            'Leaning' => 20,
            'Undecided' => 15,
            'Unknown' => 5,
            'Opposed' => 15,
            'Strong Opposition' => 5,
        ];

        $sentimentPool = [];
        foreach ($sentiments as $s => $weight) {
            for ($i = 0; $i < $weight; $i++) {
                $sentimentPool[] = $s;
            }
        }

        $created = 0;
        $skipped = 0;

        foreach ($voters as $voter) {
            // Skip some voters based on percent
            if (rand(1, 100) > $percent) {
                $skipped++;
                continue;
            }

            // Check if already has opinion for this party
            $exists = VoterOpinion::where('voter_id', $voter->voter_id)
                ->where('subject_type', 'Party')
                ->where('subject_id', $party->party_id)
                ->exists();

            if ($exists) {
                $skipped++;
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
                'notes' => null,
            ]);

            $created++;
        }

        $this->info("Created: $created opinions");
        $this->info("Skipped: $skipped");

        return 0;
    }
}
