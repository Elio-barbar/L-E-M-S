<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoteBatchSeeder extends Seeder
{
    public function run(): void
    {
        // Get polling stations
        $stations = DB::table('polling_station')->get();
        
        if ($stations->count() === 0) {
            $this->command->error('Polling stations must be seeded first!');
            return;
        }

        // Get ballots  
        $ballots = DB::table('ballot')->get();
        
        if ($ballots->count() === 0) {
            $this->command->error('Ballots must be seeded first!');
            return;
        }

        // Use the first ballot (can be randomized if needed)
        $ballot = $ballots->first();

        // Create 2-4 vote batches per station (representing different times during election day)
        foreach ($stations as $station) {
            $batchesPerStation = rand(2, 4);
            
            for ($i = 1; $i <= $batchesPerStation; $i++) {
                $openedTime = '2022-05-15 ' . sprintf('%02d', 7 + ($i - 1) * 3) . ':00:00';
                $closedTime = '2022-05-15 ' . sprintf('%02d', 7 + $i * 3) . ':00:00';
                
                // Last batch closes at 19:00 (end of voting)
                if ($i === $batchesPerStation) {
                    $closedTime = '2022-05-15 19:00:00';
                }

                $sealedBagNo = 'BAG-' . substr($station->station_id, 0, 8) . '-B' . str_pad($i, 2, '0', STR_PAD_LEFT);

                DB::table('vote_batch')->insert([
                    'batch_id' => (string) Str::uuid(),
                    'station_id' => $station->station_id,
                    'ballot_id' => $ballot->ballot_id,
                    'batch_no' => $i,
                    'opened_ts' => $openedTime,
                    'closed_ts' => $closedTime,
                    'sealed_bag_no' => $sealedBagNo,
                ]);
            }
        }

        $this->command->info('Vote batches seeded successfully!');
    }
}
