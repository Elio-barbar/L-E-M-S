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

        // Get Beirut I zone specifically
        $beirutIZone = DB::table('electoral_zone')->where('code', 'LIKE', '%BEIRUT%1%')->orWhere('name_en', 'LIKE', '%Beirut%I%')->first();
        
        // If Beirut I doesn't exist, get any zones
        $zones = $beirutIZone ? collect([$beirutIZone]) : DB::table('electoral_zone')->limit(5)->get();
        
        if ($zones->count() === 0) {
            $this->command->error('Electoral zones must be seeded first!');
            return;
        }

        // Get approved candidates by name
        $allCandidates = DB::table('candidate')->where('status', 'Approved')->get();
        
        if ($allCandidates->count() < 5) {
            $this->command->error('Not enough approved candidates. Please seed candidates first.');
            return;
        }

        // Get voters to use as submitting agents
        $voters = DB::table('voter')->limit(20)->get();
        
        if ($voters->count() === 0) {
            $this->command->warn('No voters found. Lists will be created without submitting agents.');
        }

        // Real Beirut I 2022 lists data
        $beirutILists = [
            [
                'name' => 'Lebanese Forces in Beirut I',
                'slogan' => 'For a Sovereign Capital',
                'list_no' => 1,
                'color' => '#FF0000',
                'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/thumb/a/a2/Lebanese_Forces_logo.svg/1200px-Lebanese_Forces_logo.svg.png',
                'candidates' => [
                    ['first_name_en' => 'Ghassan', 'last_name_en' => 'Hasbani', 'order' => 1],
                    ['first_name_en' => 'Nadim', 'last_name_en' => 'Gemayel', 'order' => 2],
                ]
            ],
            [
                'name' => 'We are for Beirut',
                'slogan' => 'Our Beirut, Our Strength',
                'list_no' => 2,
                'color' => '#FFA500',
                'logo_url' => 'https://pbs.twimg.com/profile_images/1495393081923178496/pB82b7_A_400x400.jpg',
                'candidates' => [
                    ['first_name_en' => 'Nicolas', 'last_name_en' => 'Sehnaoui', 'order' => 1],
                    ['first_name_en' => 'Jean', 'last_name_en' => 'Talouzian', 'order' => 2],
                ]
            ],
            [
                'name' => 'Li Watani (For my Nation)',
                'slogan' => 'The Change You Can Feel',
                'list_no' => 3,
                'color' => '#008080',
                'logo_url' => 'https://pbs.twimg.com/profile_images/1501905327299067909/Rk_jK42z_400x400.jpg',
                'candidates' => [
                    ['first_name_en' => 'Paula', 'last_name_en' => 'Yacoubian', 'order' => 1],
                    ['first_name_en' => 'Cynthia', 'last_name_en' => 'Zarazir', 'order' => 2],
                ]
            ],
        ];

        // Generic list data for other zones
        $genericListNames = [
            'Free Patriotic Movement Alliance', 'Hezbollah-Amal Alliance', 'Progressive Socialist Party List',
            'Kataeb Party List', 'National Bloc Reforms', 'Independence Movement',
            'Citizens in a State', 'National Unity Coalition', 'Democratic Gathering'
        ];

        $genericSlogans = [
            'For a Strong Lebanon',
            'Lebanon First',
            'Together We Build',
            'Resistance and Development',
            'Reform and Change',
            'Sovereignty and Independence',
            'Justice and Accountability',
            'Civil State Now',
            'Unity in Diversity',
        ];

        $colors = ['#0066CC', '#FF6600', '#CC0000', '#009900', '#9933FF', '#CC6600', '#006666', '#660066', '#CC9900'];

        $listNo = 1;
        $voterIndex = 0;

        foreach ($zones as $zone) {
            // If this is Beirut I zone, use real lists
            if ($beirutIZone && $zone->zone_id === $beirutIZone->zone_id) {
                foreach ($beirutILists as $listData) {
                    $listId = (string) Str::uuid();
                    
                    DB::table('list')->insert([
                        'list_id' => $listId,
                        'election_id' => $election->election_id,
                        'zone_id' => $zone->zone_id,
                        'name' => $listData['name'],
                        'slogan' => $listData['slogan'],
                        'list_no' => $listData['list_no'],
                        'submitting_agent_voter_id' => $voters->count() > 0 ? $voters[$voterIndex % $voters->count()]->voter_id : null,
                        'deposit_receipt_no' => 'DEP-2022-' . str_pad($listData['list_no'], 4, '0', STR_PAD_LEFT),
                        'approved' => true,
                        'color' => $listData['color'],
                        'logo_url' => $listData['logo_url'],
                    ]);

                    $voterIndex++;

                    // Add specific candidates to this list
                    foreach ($listData['candidates'] as $candData) {
                        $candidate = $allCandidates->first(function($c) use ($candData) {
                            return $c->first_name_en === $candData['first_name_en'] && 
                                   $c->last_name_en === $candData['last_name_en'];
                        });
                        
                        if ($candidate) {
                            DB::table('list_candidate')->insert([
                                'list_candidate_id' => (string) Str::uuid(),
                                'list_id' => $listId,
                                'candidate_id' => $candidate->candidate_id,
                                'order_on_list' => $candData['order'],
                                'eligibility_checked' => true,
                            ]);
                        } else {
                            $this->command->warn("Candidate {$candData['first_name_en']} {$candData['last_name_en']} not found!");
                        }
                    }

                    $listNo = max($listNo, $listData['list_no'] + 1);
                }
            } else {
                // Create generic lists for other zones
                $listsInZone = rand(2, 3);
                
                for ($i = 0; $i < $listsInZone; $i++) {
                    $listId = (string) Str::uuid();
                    $listName = $genericListNames[($listNo - 1) % count($genericListNames)];
                    
                    DB::table('list')->insert([
                        'list_id' => $listId,
                        'election_id' => $election->election_id,
                        'zone_id' => $zone->zone_id,
                        'name' => $listName . ' - ' . $zone->name_en,
                        'slogan' => $genericSlogans[array_rand($genericSlogans)],
                        'list_no' => $listNo,
                        'submitting_agent_voter_id' => $voters->count() > 0 ? $voters[$voterIndex % $voters->count()]->voter_id : null,
                        'deposit_receipt_no' => 'DEP-2022-' . str_pad($listNo, 4, '0', STR_PAD_LEFT),
                        'approved' => rand(1, 100) > 15,
                        'color' => $colors[array_rand($colors)],
                        'logo_url' => null,
                    ]);

                    $voterIndex++;

                    // Add 4-6 random candidates to each generic list
                    $numCandidates = rand(4, 6);
                    $usedCandidates = [];
                    
                    for ($j = 0; $j < $numCandidates; $j++) {
                        $candidate = $allCandidates->random();
                        
                        // Avoid duplicate candidates in the same list
                        if (!in_array($candidate->candidate_id, $usedCandidates)) {
                            DB::table('list_candidate')->insert([
                                'list_candidate_id' => (string) Str::uuid(),
                                'list_id' => $listId,
                                'candidate_id' => $candidate->candidate_id,
                                'order_on_list' => $j + 1,
                                'eligibility_checked' => rand(1, 100) > 5,
                            ]);
                            
                            $usedCandidates[] = $candidate->candidate_id;
                        }
                    }

                    $listNo++;
                }
            }
        }

        $this->command->info('List entities and list candidates seeded successfully with real Beirut I data!');
    }
}
