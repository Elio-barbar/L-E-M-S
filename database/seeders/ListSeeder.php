<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ListSeeder extends Seeder
{
    public function run(): void
    {
        // Get the 2022 election
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        
        if (!$election) {
            $this->command->error('Election must be seeded first!');
            return;
        }

        // Get some electoral zones
        $zones = DB::table('electoral_zone')->limit(5)->get();
        
        if ($zones->count() === 0) {
            $this->command->error('Electoral zones must be seeded first!');
            return;
        }

        // Get approved candidates
        $candidates = DB::table('candidate')->where('status', 'Approved')->get();
        
        if ($candidates->count() < 20) {
            $this->command->error('Not enough approved candidates. Please seed candidates first.');
            return;
        }

        // Get voters to use as submitting agents
        $voters = DB::table('voter')->limit(20)->get();
        
        if ($voters->count() === 0) {
            $this->command->warn('No voters found. Lists will be created without submitting agents.');
        }

        $listNames = [
            'Lebanese Forces List', 'Free Patriotic Movement List', 'Future Movement List',
            'Hezbollah-Amal List', 'Progressive Socialist Party List', 'Lebanese Democratic Party List',
            'Kataeb Party List', 'National Bloc List', 'Independence Movement List',
            'Beirut Reforms List', 'Citizens in a State List', 'National Unity List'
        ];

        $slogans = [
            'For a Strong Lebanon',
            'Lebanon First',
            'Together We Build',
            'Resistance and Development',
            'Reform and Change',
            'Sovereignty and Independence',
            'Justice and Accountability',
            'Civil State Now',
            'Unity in Diversity',
            'New Lebanon',
        ];

        $colors = ['Blue', 'Orange', 'Red', 'Green', 'Yellow', 'Purple', 'Brown', 'Teal', 'Navy', 'Maroon'];

        $listNo = 1;
        $candidateIndex = 0;
        $voterIndex = 0;

        foreach ($zones as $zone) {
            // Create 2-3 lists per zone
            $listsInZone = rand(2, 3);
            
            for ($i = 0; $i < $listsInZone; $i++) {
                $listId = (string) Str::uuid();
                $listName = $listNames[($listNo - 1) % count($listNames)];
                
                DB::table('list')->insert([
                    'list_id' => $listId,
                    'election_id' => $election->election_id,
                    'zone_id' => $zone->zone_id,
                    'name' => $listName . ' - ' . $zone->name_en,
                    'slogan' => $slogans[array_rand($slogans)],
                    'list_no' => $listNo,
                    'submitting_agent_voter_id' => $voters->count() > 0 ? $voters[$voterIndex % $voters->count()]->voter_id : null,
                    'deposit_receipt_no' => 'DEP-2022-' . str_pad($listNo, 4, '0', STR_PAD_LEFT),
                    'approved' => rand(1, 100) > 10,
                    'color' => $colors[array_rand($colors)],
                    'logo_url' => 'https://example.com/logos/list_' . $listNo . '.png',
                ]);

                $voterIndex++;

                // Add 4-6 candidates to each list
                $numCandidates = rand(4, min(6, $candidates->count() - $candidateIndex));
                
                for ($j = 0; $j < $numCandidates && $candidateIndex < $candidates->count(); $j++, $candidateIndex++) {
                    $candidate = $candidates[$candidateIndex];
                    
                    DB::table('list_candidate')->insert([
                        'list_candidate_id' => (string) Str::uuid(),
                        'list_id' => $listId,
                        'candidate_id' => $candidate->candidate_id,
                        'order_on_list' => $j + 1,
                        'eligibility_checked' => true,
                    ]);
                }

                $listNo++;
            }
        }

        $this->command->info('List entities and list candidates seeded successfully!');
    }
}
