<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Election;
use App\Models\ElectoralZone;
use App\Models\ListEntity;
use App\Models\Candidate;
use App\Models\PollingStation;
use App\Models\Staff;
use App\Models\Ballot;

class VoteSimulationSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🗳️  Simulating Votes (Generating Count Records)...');

        $election = Election::first();
        if (!$election) {
            $this->command->warn('No election found.');
            return;
        }

        // Get all polling stations
        $stations = PollingStation::with('center.district.electoralZones')->limit(50)->get(); // Limit to 50 stations for speed
        
        if ($stations->isEmpty()) {
            $this->command->warn('No polling stations found.');
            return;
        }

        // Get staff for counting
        $staff = Staff::first();
        $staffId = $staff ? $staff->staff_id : null;

        foreach ($stations as $station) {
            $zone = $station->center->district->electoralZones->first();
            
            if (!$zone) continue;

            // Get ballot for this zone
            $ballot = Ballot::where('zone_id', $zone->zone_id)->first();
            if (!$ballot) continue;
            
            // Get lists in this zone
            $lists = ListEntity::where('zone_id', $zone->zone_id)->get();
            
            if ($lists->isEmpty()) continue;

            // Create Vote Batch
            $batchId = (string) Str::uuid();
            DB::table('vote_batch')->insert([
                'batch_id' => $batchId,
                'station_id' => $station->station_id,
                'ballot_id' => $ballot->ballot_id,
                'batch_no' => rand(1000, 9999),
                'opened_ts' => now(),
                'closed_ts' => now()->addHours(1)
            ]);

            // Create Count Record
            $countId = (string) Str::uuid();
            DB::table('count_record')->insert([
                'count_id' => $countId,
                'batch_id' => $batchId,
                'status' => 'verified',
                'counted_by_staff_id' => $staffId,
                'count_ts' => now(),
                'count_date' => now()->toDateString()
            ]);

            // Simulate Votes
            $totalVoters = rand(1000, 5000); // Increased for realistic results
            
            foreach ($lists as $list) {
                // Random vote share
                $votes = rand(100, $totalVoters / $lists->count() * 2);
                
                DB::table('count_list_total')->insert([
                    'count_id' => $countId,
                    'list_id' => $list->list_id,
                    'vote_count' => $votes
                ]);

                // Preferential votes for candidates in this list
                $candidates = Candidate::whereHas('lists', function($q) use ($list) {
                    $q->where('list.list_id', $list->list_id);
                })->get();

                foreach ($candidates as $candidate) {
                    // Preferential votes must be <= list votes
                    $prefVotes = rand(0, $votes);
                    
                    DB::table('count_candidate_total')->insert([
                        'count_id' => $countId,
                        'candidate_id' => $candidate->candidate_id,
                        'vote_count' => $prefVotes
                    ]);
                }
            }
        }

        $this->command->info('✅ Vote Simulation Complete.');
        
        // Trigger Calculation
        $this->command->info('🧮 Calculating Results...');
        
        $resultsService = app(\App\Services\ResultsService::class);
        // Calculate for each zone
        $zones = ElectoralZone::all();
        foreach ($zones as $zone) {
            try {
                // Check if we have any counts for this zone
                $hasCounts = DB::table('count_record')
                    ->join('vote_batch', 'count_record.batch_id', '=', 'vote_batch.batch_id')
                    ->join('ballot', 'vote_batch.ballot_id', '=', 'ballot.ballot_id')
                    ->where('ballot.zone_id', $zone->zone_id)
                    ->exists();

                if ($hasCounts) {
                    $resultsService->calculateResults($election->election_id, $zone->zone_id);
                    // Publish results so they are visible
                    $resultsService->publishResults($election->election_id, $zone->zone_id);
                    $this->command->info("   - Calculated and Published for {$zone->name_en}");
                }
            } catch (\Exception $e) {
                $this->command->warn("   - Failed for {$zone->name_en}: " . $e->getMessage());
            }
        }
    }
}
