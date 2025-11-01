<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PollingCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some districts
        $achrafieh = DB::table('district')->where('code', 'ACH')->first();
        $bachoura = DB::table('district')->where('code', 'BCH')->first();
        $jdeideh = DB::table('district')->where('code', 'JDD')->first();

        if (!$achrafieh || !$bachoura || !$jdeideh) {
            $this->command->error('Districts must be seeded first!');
            return;
        }

        $centers = [
            // Achrafieh Centers
            [
                'district_id' => $achrafieh->district_id,
                'name' => 'Achrafieh Official High School',
                'code' => 'ACH-001',
                'address' => 'Achrafieh Main Street, Beirut',
                'capacity' => 500,
                'geo_lat' => 33.8938,
                'geo_lng' => 35.5158,
            ],
            [
                'district_id' => $achrafieh->district_id,
                'name' => 'Saint Joseph School - Achrafieh',
                'code' => 'ACH-002',
                'address' => 'Damascus Road, Achrafieh, Beirut',
                'capacity' => 450,
                'geo_lat' => 33.8920,
                'geo_lng' => 35.5140,
            ],
            
            // Bachoura Centers
            [
                'district_id' => $bachoura->district_id,
                'name' => 'Bachoura Public School',
                'code' => 'BCH-001',
                'address' => 'Bachoura, Beirut',
                'capacity' => 400,
                'geo_lat' => 33.8900,
                'geo_lng' => 35.5100,
            ],
            [
                'district_id' => $bachoura->district_id,
                'name' => 'Najah Secondary School',
                'code' => 'BCH-002',
                'address' => 'Bechara El Khoury Street, Beirut',
                'capacity' => 380,
                'geo_lat' => 33.8880,
                'geo_lng' => 35.5080,
            ],
            
            // Jdeideh Centers
            [
                'district_id' => $jdeideh->district_id,
                'name' => 'Jdeideh Public School',
                'code' => 'JDD-001',
                'address' => 'Main Road, Jdeideh, Metn',
                'capacity' => 550,
                'geo_lat' => 33.8800,
                'geo_lng' => 35.5500,
            ],
            [
                'district_id' => $jdeideh->district_id,
                'name' => 'Notre Dame de Jamhour',
                'code' => 'JDD-002',
                'address' => 'Jamhour, Metn',
                'capacity' => 600,
                'geo_lat' => 33.8750,
                'geo_lng' => 35.5550,
            ],
        ];

        foreach ($centers as $center) {
            DB::table('polling_center')->insert([
                'center_id' => (string) Str::uuid(),
                'district_id' => $center['district_id'],
                'name' => $center['name'],
                'code' => $center['code'],
                'address' => $center['address'],
                'capacity' => $center['capacity'],
                'geo_lat' => $center['geo_lat'],
                'geo_lng' => $center['geo_lng'],
                'type' => 'Local',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Polling Centers seeded successfully!');
    }
}
