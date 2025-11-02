<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResultAuditSeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Creates audit records for election results.
     */
    public function run(): void
    {
        // Get all elections
        $elections = DB::table('election')->get();
        
        if ($elections->count() === 0) {
            $this->command->error('Elections must be seeded first!');
            return;
        }

        // Get auditor users (role: 'admin' or staff with audit permissions)
        $auditors = DB::table('users')
            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->whereIn('roles.name', ['admin', 'super-admin'])
            ->where('model_has_roles.model_type', 'App\\Models\\User')
            ->select('users.id')
            ->distinct()
            ->get();

        if ($auditors->count() === 0) {
            // Fallback: Get any user
            $auditors = DB::table('users')->limit(5)->get();
        }

        $auditCount = 0;
        $auditStatuses = ['pending', 'in_progress', 'passed', 'failed'];
        
        $findings = [
            'passed' => [
                'All vote counts verified against physical ballot counts.',
                'No discrepancies found in vote tabulation.',
                'Results match signed protocols from polling stations.',
                'Random manual recount confirmed electronic counts.',
                'Statistical analysis shows expected patterns.',
            ],
            'failed' => [
                'Discrepancy found: Count record does not match ballot box inventory.',
                'Missing signatures on counting protocols.',
                'Unexplained vote total variation between batches.',
                'Statistical anomalies detected requiring investigation.',
                'Physical ballot count differs from recorded count by significant margin.',
            ],
            'in_progress' => [
                'Manual recount in progress for selected stations.',
                'Forensic analysis of vote patterns ongoing.',
                'Verification of voter registration against cast ballots.',
            ],
        ];

        foreach ($elections as $election) {
            // Get electoral zones for this election
            $zones = DB::table('electoral_zone')
                ->where('election_id', $election->election_id)
                ->get();

            // For past elections (PARL-2022), audit 40% of zones
            // For current elections (MUNI-2024), audit 20% (ongoing)
            $isPastElection = $election->election_id === DB::table('election')->where('code', 'PARL-2022')->value('election_id');
            $auditPercentage = $isPastElection ? 0.4 : 0.2;
            
            $numToAudit = max(1, (int)($zones->count() * $auditPercentage));
            if ($zones->count() === 0) {
                continue; // Skip if no zones
            }
            $zonesToAudit = $zones->random(min($numToAudit, $zones->count()));

            foreach ($zonesToAudit as $zone) {
                // Determine audit status based on election
                if ($isPastElection) {
                    // Past election: Most audits completed
                    $status = $this->weightedRandom([
                        'passed' => 70,
                        'failed' => 10,
                        'in_progress' => 20,
                    ]);
                } else {
                    // Current election: Most audits pending or in progress
                    $status = $this->weightedRandom([
                        'pending' => 50,
                        'in_progress' => 40,
                        'passed' => 10,
                    ]);
                }

                $auditor = $auditors->random();
                
                $auditStarted = $status !== 'pending' 
                    ? now()->subDays(rand(1, 10))
                    : null;
                
                $auditCompleted = in_array($status, ['passed', 'failed'])
                    ? now()->subDays(rand(0, 5))
                    : null;

                // Build discrepancies JSON for failed audits
                $discrepancies = null;
                if ($status === 'failed') {
                    $discrepancies = json_encode([
                        'total_votes_expected' => rand(5000, 8000),
                        'total_votes_counted' => rand(4900, 7900),
                        'variance' => rand(50, 200),
                        'affected_stations' => rand(1, 3),
                        'ballot_box_seals' => ['SEAL-2025-001', 'SEAL-2025-045'],
                    ]);
                }

                DB::table('result_audits')->insert([
                    'id' => Str::uuid(),
                    'election_id' => $election->election_id,
                    'electoral_zone_id' => $zone->zone_id,
                    'audited_by' => $auditor->id,
                    'audit_status' => $status,
                    'findings' => $status !== 'pending' ? $findings[$status][array_rand($findings[$status])] : null,
                    'discrepancies' => $discrepancies,
                    'audit_started_at' => $auditStarted,
                    'audit_completed_at' => $auditCompleted,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $auditCount++;
            }
        }

        $this->command->info("Result audits created successfully! Total: {$auditCount}");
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
