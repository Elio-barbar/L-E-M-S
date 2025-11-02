<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SurveySeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Creates opinion polls (surveys) for elections.
     */
    public function run(): void
    {
        // Get all elections
        $elections = DB::table('election')->get();
        
        if ($elections->count() === 0) {
            $this->command->error('Elections must be seeded first!');
            return;
        }

        $surveyCount = 0;
        $resultCount = 0;

        // Lebanese and international polling organizations
        $organizations = [
            'Statistics Lebanon',
            'Information International SAL',
            'Arab Barometer',
            'Pew Research Center',
            'Zogby Research Services',
            'Lebanese Center for Policy Studies (LCPS)',
            'Issam Fares Institute - AUB',
            'Konrad Adenauer Stiftung',
            'International Republican Institute (IRI)',
            'National Democratic Institute (NDI)',
        ];

        $methodologies = [
            'Telephone survey (Random digit dialing)',
            'Face-to-face interviews',
            'Online panel survey',
            'Mixed-mode (Phone + Online)',
            'Stratified random sampling',
            'Multi-stage cluster sampling',
        ];

        foreach ($elections as $election) {
            // For PARL-2022: 8 surveys (past)
            // For MUNI-2024: 5 surveys (ongoing)
            $isPastElection = $election->code === 'PARL-2022';
            $surveyNum = $isPastElection ? 8 : 5;

            // Determine survey period (during campaign)
            if ($isPastElection) {
                $campaignStart = Carbon::create(2022, 3, 1);
                $electionDay = Carbon::create(2022, 5, 15);
            } else {
                $campaignStart = Carbon::create(2024, 3, 1);
                $electionDay = Carbon::create(2024, 5, 30);
            }

            // Get electoral zones for this election
            $zones = DB::table('electoral_zone')
                ->where('election_id', $election->election_id)
                ->get();

            // Get approved lists and candidates
            $lists = DB::table('list')
                ->where('election_id', $election->election_id)
                ->where('approved', true)
                ->get();

            $parties = DB::table('party')->get();

            for ($i = 0; $i < $surveyNum; $i++) {
                $org = $organizations[array_rand($organizations)];
                $methodology = $methodologies[array_rand($methodologies)];
                
                // Surveys released every 1-2 weeks during campaign
                $fieldEnd = $campaignStart->copy()->addWeeks($i * 2);
                $fieldStart = $fieldEnd->copy()->subDays(rand(7, 14));
                
                $sampleSize = rand(800, 2500);
                $marginError = round(98 / sqrt($sampleSize), 2); // Simplified calculation

                $surveyId = Str::uuid();

                $surveyTitle = $isPastElection 
                    ? "Parliamentary Election 2022 - Poll " . ($i + 1)
                    : "Municipal Election 2024 - Poll " . ($i + 1);

                DB::table('survey')->insert([
                    'survey_id' => $surveyId,
                    'election_id' => $election->election_id,
                    'title' => $surveyTitle,
                    'org' => $org,
                    'methodology' => $methodology,
                    'sample_size' => $sampleSize,
                    'field_start' => $fieldStart,
                    'field_end' => $fieldEnd,
                    'margin_error' => $marginError,
                    'url' => 'https://surveys.lebanon.org/' . Str::slug($surveyTitle),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $surveyCount++;

                // Create survey results for lists and candidates
                // National-level results
                $totalPercentage = 0;
                $listResults = [];

                // Generate random support percentages for lists
                foreach ($lists as $index => $list) {
                    // Top lists get more support
                    $baseSupport = $index < 3 ? rand(15, 30) : rand(5, 15);
                    $listResults[$list->list_id] = $baseSupport;
                    $totalPercentage += $baseSupport;
                }

                // Normalize to 100% (accounting for undecided/others)
                $normalizedTotal = 85; // Leave 15% for undecided
                foreach ($listResults as $listId => $support) {
                    $normalizedSupport = ($support / $totalPercentage) * $normalizedTotal;
                    
                    DB::table('survey_result')->insert([
                        'surv_res_id' => Str::uuid(),
                        'survey_id' => $surveyId,
                        'zone_id' => null, // National level
                        'subject_type' => 'List',
                        'subject_id' => $listId,
                        'metric' => 'Intent',
                        'value_pct' => round($normalizedSupport, 2),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    $resultCount++;
                }

                // Zone-level results for 3 random zones
                $sampledZones = $zones->random(min(3, $zones->count()));
                
                foreach ($sampledZones as $zone) {
                    // Get lists for this zone
                    $zoneLists = DB::table('list')
                        ->where('zone_id', $zone->zone_id)
                        ->where('approved', true)
                        ->get();

                    $zoneTotal = 0;
                    $zoneResults = [];

                    foreach ($zoneLists as $zoneList) {
                        $support = rand(5, 35);
                        $zoneResults[$zoneList->list_id] = $support;
                        $zoneTotal += $support;
                    }

                    // Normalize to 85% (leave room for undecided)
                    foreach ($zoneResults as $listId => $support) {
                        $normalizedSupport = ($support / $zoneTotal) * 85;
                        
                        DB::table('survey_result')->insert([
                            'surv_res_id' => Str::uuid(),
                            'survey_id' => $surveyId,
                            'zone_id' => $zone->zone_id,
                            'subject_type' => 'List',
                            'subject_id' => $listId,
                            'metric' => 'Intent',
                            'value_pct' => round($normalizedSupport, 2),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        
                        $resultCount++;
                    }
                }

                // Party approval ratings (national level)
                foreach ($parties as $party) {
                    $approval = rand(10, 60); // Approval percentage
                    
                    DB::table('survey_result')->insert([
                        'surv_res_id' => Str::uuid(),
                        'survey_id' => $surveyId,
                        'zone_id' => null,
                        'subject_type' => 'Party',
                        'subject_id' => $party->party_id,
                        'metric' => 'Approval',
                        'value_pct' => $approval,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    $resultCount++;
                }

                // Top candidate approval (3-5 candidates)
                $topCandidates = DB::table('candidate')
                    ->join('list_candidate', 'candidate.candidate_id', '=', 'list_candidate.candidate_id')
                    ->join('list', 'list_candidate.list_id', '=', 'list.list_id')
                    ->where('list.election_id', $election->election_id)
                    ->where('list.approved', true)
                    ->inRandomOrder()
                    ->limit(rand(3, 5))
                    ->select('candidate.candidate_id')
                    ->get();

                foreach ($topCandidates as $candidate) {
                    $approval = rand(20, 70);
                    
                    DB::table('survey_result')->insert([
                        'surv_res_id' => Str::uuid(),
                        'survey_id' => $surveyId,
                        'zone_id' => null,
                        'subject_type' => 'Candidate',
                        'subject_id' => $candidate->candidate_id,
                        'metric' => 'Approval',
                        'value_pct' => $approval,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    $resultCount++;
                }
            }
        }

        $this->command->info("Surveys and results seeded successfully!");
        $this->command->info("Surveys: {$surveyCount}, Results: {$resultCount}");
    }
}
