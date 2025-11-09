<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ObserverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PARL-2022')->first();

        if (!$election) {
            $this->command->error('Elections must be seeded first!');
            return;
        }

        // Create Observer Missions
        $missions = [
            [
                'org_name' => 'Lebanese Association for Democratic Elections (LADE)',
                'type' => 'Domestic',
                'contact_person' => 'Dr. Ahmad Hariri',
                'contact_email' => 'contact@lade.org.lb',
                'contact_phone' => '+9611234567',
                'accreditation_status' => 'approved',
                'accred_decree_no' => 'DECREE-2026-001',
            ],
            [
                'org_name' => 'European Union Election Observation Mission',
                'type' => 'International',
                'contact_person' => 'Ms. Elena Schmidt',
                'contact_email' => 'info@eueom-lebanon.eu',
                'contact_phone' => '+9611234568',
                'accreditation_status' => 'approved',
                'accred_decree_no' => 'DECREE-2026-002',
            ],
            [
                'org_name' => 'Carter Center Election Monitoring Team',
                'type' => 'International',
                'contact_person' => 'Mr. John Anderson',
                'contact_email' => 'lebanon@cartercenter.org',
                'contact_phone' => '+9611234569',
                'accreditation_status' => 'approved',
                'accred_decree_no' => 'DECREE-2026-003',
            ],
            [
                'org_name' => 'Lebanese Transparency Association',
                'type' => 'Domestic',
                'contact_person' => 'Ms. Rania Khoury',
                'contact_email' => 'info@transparency-lb.org',
                'contact_phone' => '+9611234570',
                'accreditation_status' => 'pending_approval',
                'accred_decree_no' => null,
            ],
        ];

        $missionIds = [];
        foreach ($missions as $mission) {
            $missionId = (string) Str::uuid();
            $missionIds[] = $missionId;
            
            DB::table('observer_mission')->insert([
                'mission_id' => $missionId,
                'org_name' => $mission['org_name'],
                'type' => $mission['type'],
                'contact_person' => $mission['contact_person'],
                'contact_email' => $mission['contact_email'],
                'contact_phone' => $mission['contact_phone'],
                'accreditation_status' => $mission['accreditation_status'],
                'accred_decree_no' => $mission['accred_decree_no'],
            ]);
        }

        // Create Accreditations for each mission
        $names = ['John Smith', 'Maria Garcia', 'Ahmed Hassan', 'Sophie Dubois', 'David Cohen', 
                  'Layla Ibrahim', 'Michael Brown', 'Fatima Al-Sayed', 'Pierre Leclerc', 'Sara Mansour'];

        foreach ($missionIds as $index => $missionId) {
            // Only create accreditations for approved missions
            if ($missions[$index]['accreditation_status'] === 'approved') {
                $accredCount = rand(3, 6);
                
                for ($i = 0; $i < $accredCount; $i++) {
                    $accredId = (string) Str::uuid();
                    $badgeNumber = 'OBS-' . date('Ymd') . '-' . str_pad($index * 10 + $i + 1, 5, '0', STR_PAD_LEFT);
                    
                    $holderName = $names[array_rand($names)];
                    $nameParts = explode(' ', $holderName);
                    
                    DB::table('observer_accreditation')->insert([
                        'obs_acc_id' => $accredId,
                        'mission_id' => $missionId,
                        'holder_first_name_en' => $nameParts[0] ?? '',
                        'holder_middle_name_en' => $nameParts[1] ?? null,
                        'holder_last_name_en' => $nameParts[2] ?? ($nameParts[1] ?? ''),
                        'holder_first_name_ar' => null,
                        'holder_middle_name_ar' => null,
                        'holder_last_name_ar' => null,
                        'badge_no' => $badgeNumber,
                        'valid_from' => now()->subDays(10),
                        'valid_to' => now()->addMonths(6),
                    ]);

                    // Create reports for some accreditations
                    if (rand(0, 1)) {
                        $reportCount = rand(1, 3);
                        for ($j = 0; $j < $reportCount; $j++) {
                            // Generate a summary instead of JSON fields
                            $transparency = rand(3, 5);
                            $organization = rand(3, 5);
                            $accessibility = rand(3, 5);
                            $security = rand(4, 5);
                            
                            $summary = "OBSERVER REPORT SUMMARY\n\n";
                            $summary .= "Overall Assessment: The electoral process was conducted in a transparent manner.\n\n";
                            $summary .= "Scores:\n";
                            $summary .= "- Transparency: {$transparency}/5\n";
                            $summary .= "- Organization: {$organization}/5\n";
                            $summary .= "- Accessibility: {$accessibility}/5\n";
                            $summary .= "- Security: {$security}/5\n\n";
                            $summary .= "Issues Identified:\n";
                            $summary .= "- Minor delays in opening\n";
                            $summary .= "- Some confusion with voter lists\n\n";
                            $summary .= "Recommendations:\n";
                            $summary .= "- Better training for staff\n";
                            $summary .= "- Improved signage\n";
                            
                            DB::table('observer_report')->insert([
                                'obs_report_id' => (string) Str::uuid(),
                                'mission_id' => $missionId,
                                'election_id' => $election->election_id,
                                'scope' => ['Station', 'District', 'Zone', 'National'][array_rand(['Station', 'District', 'Zone', 'National'])],
                                'submitted_ts' => rand(0, 1) ? now()->subDays(rand(1, 30)) : null,
                                'summary' => $summary,
                                'url' => 'https://reports.example.com/report-' . Str::random(8),
                            ]);
                        }
                    }
                }
            }
        }

        $this->command->info('Observer Missions, Accreditations, and Reports seeded successfully!');
    }
}
