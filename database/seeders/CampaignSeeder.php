<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $election = DB::table('election')->where('code', 'PARL-2022')->first();
        $candidates = DB::table('candidate')->where('status', 'Approved')->limit(10)->get();
        $lists = DB::table('list')->where('approved', true)->limit(5)->get();
        $parties = DB::table('party')->limit(5)->get();

        if (!$election || $candidates->count() === 0) {
            $this->command->error('Election and Candidates must be seeded first!');
            return;
        }

        $materialTypes = ['Poster', 'Flyer', 'Video', 'Social', 'Billboard'];
        
        // Campaign materials for candidates
        foreach ($candidates as $candidate) {
            $numMaterials = rand(2, 5);
            for ($i = 0; $i < $numMaterials; $i++) {
                $type = $materialTypes[array_rand($materialTypes)];
                $approved = rand(1, 100) > 10;
                
                DB::table('campaign_material')->insert([
                    'material_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'subject_type' => 'Candidate',
                    'subject_id' => $candidate->candidate_id,
                    'type' => $type,
                    'url_or_hash' => $type === 'Social' ? 'https://facebook.com/post/' . rand(100000, 999999) : 'hash_' . Str::random(16),
                    'approved' => $approved,
                    'approval_ts' => $approved ? now()->subDays(rand(1, 60)) : null,
                    'takedown_ts' => (!$approved && rand(1, 5) === 1) ? now()->subDays(rand(1, 30)) : null,
                    'created_at' => now()->subDays(rand(1, 90)),
                    'updated_at' => now()->subDays(rand(0, 45)),
                ]);
            }

            // Campaign events for candidates
            $numEvents = rand(1, 3);
            for ($i = 0; $i < $numEvents; $i++) {
                $startDate = '2022-' . sprintf('%02d', rand(3, 5)) . '-' . sprintf('%02d', rand(1, 28));
                
                DB::table('campaign_event')->insert([
                    'event_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'subject_type' => 'Candidate',
                    'subject_id' => $candidate->candidate_id,
                    'name' => 'Town Hall Meeting - ' . $candidate->full_name_en,
                    'start_ts' => $startDate . ' 18:00:00',
                    'end_ts' => $startDate . ' 21:00:00',
                    'venue' => 'Community Center, District ' . rand(1, 13),
                    'created_at' => now()->subDays(rand(60, 120)),
                    'updated_at' => now()->subDays(rand(0, 60)),
                ]);
            }
        }

        // Campaign materials for lists
        foreach ($lists as $list) {
            $numMaterials = rand(3, 6);
            for ($i = 0; $i < $numMaterials; $i++) {
                $type = $materialTypes[array_rand($materialTypes)];
                
                DB::table('campaign_material')->insert([
                    'material_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'subject_type' => 'List',
                    'subject_id' => $list->list_id,
                    'type' => $type,
                    'url_or_hash' => $type === 'Video' ? 'https://youtube.com/watch?v=' . Str::random(11) : 'hash_' . Str::random(16),
                    'approved' => rand(1, 100) > 15,
                    'approval_ts' => rand(1, 100) > 15 ? now()->subDays(rand(1, 60)) : null,
                    'takedown_ts' => null,
                    'created_at' => now()->subDays(rand(1, 90)),
                    'updated_at' => now()->subDays(rand(0, 45)),
                ]);
            }
        }

        // Campaign materials for parties
        foreach ($parties as $party) {
            $numMaterials = rand(4, 8);
            for ($i = 0; $i < $numMaterials; $i++) {
                $type = $materialTypes[array_rand($materialTypes)];
                
                DB::table('campaign_material')->insert([
                    'material_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'subject_type' => 'Party',
                    'subject_id' => $party->party_id,
                    'type' => $type,
                    'url_or_hash' => 'material_' . Str::random(20),
                    'approved' => true,
                    'approval_ts' => now()->subDays(rand(1, 60)),
                    'takedown_ts' => null,
                    'created_at' => now()->subDays(rand(1, 90)),
                    'updated_at' => now()->subDays(rand(0, 45)),
                ]);
            }
        }

        $this->command->info('Campaign materials and events seeded successfully!');
    }
}
