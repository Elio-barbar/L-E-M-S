<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BallotSeeder extends Seeder
{
    public function run(): void
    {
        // Get the election and zones
        // Get the election and zones
        $election = DB::table('election')->where('code', 'PE-2022')->orWhere('code', 'PE2022')->first();
        $zones = DB::table('electoral_zone')->get();
        
        if (!$election || $zones->count() === 0) {
            $this->command->error('Election and electoral zones must be seeded first!');
            return;
        }

        if (!$election) {
            $this->command->error("Election PE-2022 not found in DB! Found: " . DB::table('election')->count() . " elections.");
        }
        if ($zones->count() === 0) {
            $this->command->error("No zones found in DB!");
        }

        if (!$election || $zones->count() === 0) {
            return;
        }

        // Create one ballot design per electoral zone
        foreach ($zones as $zone) {
            // Check if exists
            $exists = DB::table('ballot')
                ->where('election_id', $election->election_id)
                ->where('zone_id', $zone->zone_id)
                ->exists();

            if (!$exists) {
                $securityFeatures = [
                    'watermark' => 'Lebanese Cedar emblem',
                    'serial_number' => true,
                    'barcode' => 'QR Code with zone + list encoding',
                    'special_ink' => 'UV reactive ink',
                    'security_thread' => 'Embedded security thread',
                    'microprinting' => 'Microscopic text around borders',
                ];

                DB::table('ballot')->insert([
                    'ballot_id' => (string) Str::uuid(),
                    'election_id' => $election->election_id,
                    'zone_id' => $zone->zone_id,
                    'design_version' => 1,
                    'security_features' => json_encode($securityFeatures),
                    'type' => 'Paper', // Lebanese elections use paper ballots
                ]);
            }
        }

        $this->command->info('Ballots seeded successfully!');
    }
}
