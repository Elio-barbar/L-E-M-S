<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdjudicationSeeder extends Seeder
{
    public function run(): void
    {
        // Get complaints
        $complaints = DB::table('complaint')->get();
        
        if ($complaints->count() === 0) {
            $this->command->error('Complaints must be seeded first!');
            return;
        }

        $bodies = ['StationCmte', 'DistrictCmte', 'NationalCmte', 'Court'];
        $decisions = [
            'Upheld - Corrective action taken',
            'Partially upheld - Limited remedy',
            'Dismissed - Insufficient evidence',
            'Dismissed - Procedurally invalid',
            'Referred to higher authority',
            'Under investigation',
            'Settled through mediation',
        ];

        // Create adjudications for 70% of complaints
        $complaintsToAdjudicate = $complaints->shuffle()->take((int)($complaints->count() * 0.7));

        foreach ($complaintsToAdjudicate as $complaint) {
            // Determine body based on complaint priority
            $body = 'StationCmte';
            if ($complaint->priority === 'High' || $complaint->priority === 'Critical') {
                $body = $bodies[array_rand(['DistrictCmte', 'NationalCmte', 'Court'])];
            } elseif ($complaint->priority === 'Medium') {
                $body = rand(1, 10) > 5 ? 'DistrictCmte' : 'StationCmte';
            }

            $decision = $decisions[array_rand($decisions)];
            
            // Only resolved/escalated complaints have decisions
            $decisionTs = null;
            if (in_array($complaint->status, ['Resolved', 'Escalated'])) {
                $decisionTs = date('Y-m-d H:i:s', strtotime($complaint->filed_ts) + rand(3600, 172800)); // 1 hour to 2 days later
            }

            $notes = 'Adjudication conducted by ' . $body . '. ';
            $notes .= 'Evidence reviewed and decision made based on election law provisions. ';
            
            if (str_contains($decision, 'Upheld')) {
                $notes .= 'Complaint found to be valid. ';
            } elseif (str_contains($decision, 'Dismissed')) {
                $notes .= 'Complaint did not meet the required threshold for action. ';
            }

            DB::table('adjudication')->insert([
                'adj_id' => (string) Str::uuid(),
                'complaint_id' => $complaint->complaint_id,
                'body' => $body,
                'decision' => $decision,
                'decision_ts' => $decisionTs,
                'notes' => $notes,
                'attachments_url' => $decisionTs ? 'https://lems-storage.lb/adjudications/' . $complaint->complaint_id . '.pdf' : null,
            ]);
        }

        $this->command->info('Adjudications seeded successfully!');
    }
}
