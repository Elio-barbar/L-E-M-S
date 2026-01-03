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
        $beirut = DB::table('district')->where('code', 'BEY-1')->first();
        $metn = DB::table('district')->where('code', 'ML-MAT')->first();
        $baabda = DB::table('district')->where('code', 'ML-BAA')->first();

        if (!$beirut || !$metn || !$baabda) {
            $this->command->error('Districts must be seeded first!');
            return;
        }

        // Helper to get a city ID for a district
        $getCityId = function($districtId) {
            $city = DB::table('city')->where('district_id', $districtId)->inRandomOrder()->first();
            return $city ? $city->city_id : null;
        };

        $centers = [
            // Beirut Centers
            [
                'district_id' => $beirut->district_id,
                'city_id' => $getCityId($beirut->district_id),
                'name' => 'Beirut Official High School',
                'code' => 'BEY-001',
                'address' => 'Hamra Street, Beirut',
                'capacity' => 500,
                'geo_lat' => 33.8938,
                'geo_lng' => 35.5158,
            ],
            [
                'district_id' => $beirut->district_id,
                'city_id' => $getCityId($beirut->district_id),
                'name' => 'Saint Joseph School - Beirut',
                'code' => 'BEY-002',
                'address' => 'Achrafieh, Beirut',
                'capacity' => 450,
                'geo_lat' => 33.8920,
                'geo_lng' => 35.5140,
            ],
            
            // Metn Centers
            [
                'district_id' => $metn->district_id,
                'city_id' => $getCityId($metn->district_id),
                'name' => 'Metn Public School',
                'code' => 'METN-001',
                'address' => 'Jdeideh, Metn',
                'capacity' => 400,
                'geo_lat' => 33.8900,
                'geo_lng' => 35.5100,
            ],
            [
                'district_id' => $metn->district_id,
                'city_id' => $getCityId($metn->district_id),
                'name' => 'Notre Dame Secondary School',
                'code' => 'METN-002',
                'address' => 'Jamhour, Metn',
                'capacity' => 380,
                'geo_lat' => 33.8880,
                'geo_lng' => 35.5080,
            ],
            
            // Baabda Centers
            [
                'district_id' => $baabda->district_id,
                'city_id' => $getCityId($baabda->district_id),
                'name' => 'Baabda Public School',
                'code' => 'BBD-001',
                'address' => 'Main Road, Baabda',
                'capacity' => 550,
                'geo_lat' => 33.8800,
                'geo_lng' => 35.5500,
            ],
            [
                'district_id' => $baabda->district_id,
                'city_id' => $getCityId($baabda->district_id),
                'name' => 'Baabda High School',
                'code' => 'BBD-002',
                'address' => 'Presidential Palace Area, Baabda',
                'capacity' => 600,
                'geo_lat' => 33.8750,
                'geo_lng' => 35.5550,
            ],
        ];

        foreach ($centers as $center) {
            try {
                // Check existance to be safe
                 $exists = DB::table('polling_center')->where('code', $center['code'])->exists();
                 if (!$exists) {
                    DB::table('polling_center')->insert([
                        'center_id' => (string) Str::uuid(),
                        'district_id' => $center['district_id'],
                        'city_id' => $center['city_id'],
                        'name' => $center['name'],
                        'code' => $center['code'],
                        'address' => $center['address'],
                        'capacity' => $center['capacity'],
                        'geo_lat' => (float) $center['geo_lat'],
                        'geo_lng' => (float) $center['geo_lng'],
                        'type' => 'Local',
                    ]);
                 }
            } catch (\Exception $e) {
                $this->command->error("Failed to insert center {$center['code']}: " . $e->getMessage());
                // throw $e; // Don't rethrow, just log to see what happens with others
            }
        }

        $this->command->info('Polling Centers seeded successfully!');
    }
}
