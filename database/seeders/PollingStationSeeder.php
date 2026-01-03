<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PollingStationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get polling centers
        $centers = DB::table('polling_center')->get();

        if ($centers->count() === 0) {
            $this->command->error('Polling Centers must be seeded first!');
            return;
        }

        foreach ($centers as $center) {
            // Check if center already has stations (seeded by NorthLebanonSeeder etc)
            $existingStations = DB::table('polling_station')->where('center_id', $center->center_id)->exists();
            if ($existingStations) {
                continue;
            }

            // Create 3-5 stations per center
            $stationCount = rand(3, 5);
            
            for ($i = 1; $i <= $stationCount; $i++) {
                DB::table('polling_station')->insert([
                    'station_id' => (string) Str::uuid(),
                    'center_id' => $center->center_id,
                    'code' => $center->code . '-S' . $i,
                    'station_no' => $i,
                    'capacity' => rand(80, 120),
                    'accessibility' => $i === 1, // First station is accessible
                ]);
            }
        }

        $this->command->info('Polling Stations seeded successfully!');
    }
}
