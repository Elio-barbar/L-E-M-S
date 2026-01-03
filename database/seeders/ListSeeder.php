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
        $election = DB::table('election')->where('code', 'PE-2022')->orWhere('code', 'PE2022')->first();
        
        if (!$election) {
            $this->command->error('Election must be seeded first!');
            return;
        }

        // Get all zones
        $zones = DB::table('electoral_zone')->get();
        
        if ($zones->count() === 0) {
            $this->command->error('Electoral zones must be seeded first!');
            return;
        }

        // Get approved candidates
        $allCandidates = DB::table('candidate')->where('status', 'Approved')->get();
        
        if ($allCandidates->count() < 50) {
            $this->command->error('Not enough approved candidates. Please seed candidates first.');
            return;
        }

        // Get voters to use as submitting agents
        $voters = DB::table('voter')->limit(50)->get();
        
        // Generic list templates
        $listTemplates = [
            ['name' => 'Hope and Loyalty', 'slogan' => 'Resistance and Development', 'color' => '#FFFF00'], // Hezbollah/Amal
            ['name' => 'Strong Republic', 'slogan' => 'Sovereignty and Freedom', 'color' => '#FF0000'], // LF
            ['name' => 'Free Patriotic Movement', 'slogan' => 'Strong Lebanon', 'color' => '#FFA500'], // FPM
            ['name' => 'Progressive Socialist', 'slogan' => 'Voice of the Mountain', 'color' => '#0000FF'], // PSP
            ['name' => 'Kataeb Party', 'slogan' => 'At Your Service', 'color' => '#008000'], // Kataeb
            ['name' => 'Change Forces', 'slogan' => 'For the People', 'color' => '#008080'], // Civil Society
            ['name' => 'Beirut Madinati', 'slogan' => 'Beirut for its People', 'color' => '#800080'], // Civil Society
            ['name' => 'Future Movement', 'slogan' => 'Lebanon First', 'color' => '#000080'], // Future
            ['name' => 'Marada Movement', 'slogan' => 'My Nation My Right', 'color' => '#006400'], // Marada
            ['name' => 'Independent Alliance', 'slogan' => 'Neither East nor West', 'color' => '#808080'], // Indep
        ];

        // Shuffle candidates to distribute them randomly across zones
        $shuffledCandidates = $allCandidates->shuffle();
        $candidateIndex = 0;
        $totalCandidates = $shuffledCandidates->count();

        foreach ($zones as $zone) {
            // Determine how many lists to create (3 to 5 lists per zone)
            $numLists = rand(3, 5);
            
            // Pick random templates for this zone
            $zoneTemplates = collect($listTemplates)->shuffle()->take($numLists);
            
            $listNo = 1;
            foreach ($zoneTemplates as $template) {
                $listId = (string) Str::uuid();
                
                // Create the list
                DB::table('list')->insert([
                    'list_id' => $listId,
                    'election_id' => $election->election_id,
                    'zone_id' => $zone->zone_id,
                    'name' => $template['name'] . ' - ' . $zone->name_en, // Append zone name to make unique
                    'slogan' => $template['slogan'],
                    'list_no' => $listNo,
                    'submitting_agent_voter_id' => $voters->isNotEmpty() ? $voters->random()->voter_id : null,
                    'deposit_receipt_no' => 'DEP-2022-' . $zone->code . '-' . str_pad($listNo, 3, '0', STR_PAD_LEFT),
                    'approved' => true,
                    'color' => $template['color'],
                    'logo_url' => 'https://via.placeholder.com/150',
                ]);

                // Assign 5-8 candidates to this list
                $candidatesPerList = rand(5, 8);
                
                for ($i = 0; $i < $candidatesPerList; $i++) {
                    if ($candidateIndex >= $totalCandidates) {
                        break; // Stop if we run out of candidates
                    }

                    $candidate = $shuffledCandidates[$candidateIndex];
                    $candidateIndex++;

                    DB::table('list_candidate')->insert([
                        'list_candidate_id' => (string) Str::uuid(),
                        'list_id' => $listId,
                        'candidate_id' => $candidate->candidate_id,
                        'order_on_list' => $i + 1,
                        'eligibility_checked' => true,
                    ]);
                }
                
                $listNo++;
            }
        }
        
        $this->command->info('Lists seeded successfully for all zones!');
    }
}
