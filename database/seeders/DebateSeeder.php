<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DebateSeeder extends Seeder
{
    /**
     * Run the database seeder.
     * Creates televised debates for elections.
     */
    public function run(): void
    {
        // Get all elections
        $elections = DB::table('election')->get();
        
        if ($elections->count() === 0) {
            $this->command->error('Elections must be seeded first!');
            return;
        }

        $debateCount = 0;
        $participantCount = 0;

        // Lebanese TV stations and organizations
        $hosts = [
            'LBCI - Lebanese Broadcasting Corporation',
            'MTV Lebanon',
            'Al Jadeed TV',
            'Future TV',
            'OTV',
            'National Broadcasting Network (NBN)',
            'Lebanese Debate Association',
            'Beirut Press Club',
        ];

        $venues = [
            'LBCI Studios, Adma',
            'MTV Studios, Naccache',
            'Al Jadeed Studios, Beirut',
            'Seaside Arena, Beirut',
            'Forum de Beyrouth',
            'UNESCO Palace, Beirut',
            'Université Saint-Joseph, Beirut',
            'American University of Beirut - Assembly Hall',
        ];

        $topics = [
            'Economic Reform and Fighting Corruption',
            'National Sovereignty and Foreign Relations',
            'Education System Reform',
            'Healthcare and Social Services',
            'Environmental Protection and Waste Management',
            'Youth Employment and Brain Drain',
            'Energy Crisis and Electricity Reform',
            'Banking Sector and Financial Recovery',
            'Infrastructure Development',
            'Civil Rights and Personal Status Laws',
            'Municipal Services and Local Governance',
            'Fighting Sectarianism and Building National Unity',
        ];

        foreach ($elections as $election) {
            // For PARL-2022: 5 completed debates (past)
            // For MUNI-2024: 3 scheduled debates (upcoming)
            $isPastElection = $election->code === 'PARL-2022';
            $debateNum = $isPastElection ? 5 : 3;

            for ($i = 0; $i < $debateNum; $i++) {
                if ($isPastElection) {
                    // Past debates - during campaign period (March-May 2022)
                    $startDate = Carbon::create(2022, 3, 15)->addDays($i * 12);
                    $status = 'Completed';
                } else {
                    // Future debates - during campaign period (March-May 2024)
                    $startDate = Carbon::create(2024, 3, 20)->addDays($i * 10);
                    $status = $startDate->isPast() ? 'Completed' : 'Scheduled';
                }

                $debateId = Str::uuid();
                $host = $hosts[array_rand($hosts)];
                $venue = $venues[array_rand($venues)];
                $topic = $topics[array_rand($topics)];

                DB::table('debate')->insert([
                    'debate_id' => $debateId,
                    'election_id' => $election->election_id,
                    'topic' => $topic,
                    'host_org' => $host,
                    'venue' => $venue,
                    'start_ts' => $startDate->setTime(20, 0, 0), // 8 PM
                    'end_ts' => $startDate->copy()->addHours(2), // 2-hour debate
                    'broadcast_url' => $status === 'Completed' 
                        ? 'https://lbci.com.lb/debates/replay-' . strtolower(str_replace(' ', '-', $topic))
                        : null,
                    'status' => $status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $debateCount++;

                // Add debate participants (candidates)
                // Get candidates for this election through list_candidate join
                $candidates = DB::table('candidate')
                    ->join('list_candidate', 'candidate.candidate_id', '=', 'list_candidate.candidate_id')
                    ->join('list', 'list_candidate.list_id', '=', 'list.list_id')
                    ->where('list.election_id', $election->election_id)
                    ->where('list.approved', true)
                    ->select('candidate.candidate_id')
                    ->inRandomOrder()
                    ->limit(rand(4, 6)) // 4-6 candidates per debate
                    ->get();

                foreach ($candidates as $candidate) {
                    DB::table('debate_participant')->insert([
                        'deb_part_id' => Str::uuid(),
                        'debate_id' => $debateId,
                        'candidate_id' => $candidate->candidate_id,
                        'role' => 'Speaker',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    
                    $participantCount++;
                }

                // Add moderator (no candidate_id - external moderator)
                DB::table('debate_participant')->insert([
                    'deb_part_id' => Str::uuid(),
                    'debate_id' => $debateId,
                    'candidate_id' => null, // External moderator
                    'role' => 'Moderator',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $participantCount++;
            }
        }

        $this->command->info("Debates and participants seeded successfully!");
        $this->command->info("Debates: {$debateCount}, Participants: {$participantCount}");
    }
}
