<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AllianceSeeder extends Seeder
{
    public function run(): void
    {
        // Get some parties
        $parties = DB::table('party')->limit(10)->get();
        
        if ($parties->count() < 4) {
            $this->command->error('Not enough parties to create alliances. Please seed parties first.');
            return;
        }

        $alliances = [
            [
                'name' => 'March 8 Alliance',
                'description' => 'Political alliance formed in 2005 supporting Syrian presence',
                'formed_on' => '2005-03-08',
            ],
            [
                'name' => 'March 14 Alliance',
                'description' => 'Political alliance formed in 2005 opposing Syrian presence',
                'formed_on' => '2005-03-14',
            ],
            [
                'name' => 'Change and Reform Bloc',
                'description' => 'Political bloc advocating for political reform',
                'formed_on' => '2006-01-15',
            ],
            [
                'name' => 'National Unity Coalition',
                'description' => 'Coalition promoting national unity and dialogue',
                'formed_on' => '2020-06-01',
            ],
        ];

        foreach ($alliances as $idx => $alliance) {
            // Check if alliance exists
            $existing = DB::table('alliance')->where('name', $alliance['name'])->first();
            
            if ($existing) {
                // Use existing ID
                $allianceId = $existing->alliance_id;
            } else {
                // Create new
                $allianceId = (string) Str::uuid();
                DB::table('alliance')->insert([
                    'alliance_id' => $allianceId,
                    'name' => $alliance['name'],
                    'description' => $alliance['description'],
                    'formed_on' => $alliance['formed_on'],
                    'dissolved_on' => null,
                ]);

                // Add 2-4 parties to each NEW alliance (skip if existing to avoid duplicating links)
                $numParties = rand(2, min(4, $parties->count()));
                $selectedParties = $parties->random($numParties);
                
                foreach ($selectedParties as $partyIdx => $party) {
                    DB::table('party_alliance')->insert([
                        'party_alliance_id' => (string) Str::uuid(),
                        'alliance_id' => $allianceId,
                        'party_id' => $party->party_id,
                        'role' => $partyIdx === 0 ? 'Lead' : 'Member',
                        'start_on' => $alliance['formed_on'],
                        'end_on' => null,
                    ]);
                }
            }
        }

        $this->command->info('Alliances and party alliances seeded successfully!');
    }
}
