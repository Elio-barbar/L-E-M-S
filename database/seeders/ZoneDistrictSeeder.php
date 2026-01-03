<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZoneDistrictSeeder extends Seeder
{
    /**
     * Seed zone-district relationships
     * Links electoral zones to their constituent districts
     */
    public function run(): void
    {
        // Get zones and districts
        $zones = DB::table('electoral_zone')->select('zone_id', 'code')->get()->keyBy('code');
        $districts = DB::table('district')->select('district_id', 'code')->get()->keyBy('code');

        // Map zones to districts based on Law 44/2017
        $zoneDistrictMappings = [
            // Beirut zones - both map to Beirut district
            'BEY1' => ['BEY-1'],
            'BEY2' => ['BEY-1'],

            // Mount Lebanon zones
            'ML1' => ['ML-KES', 'ML-JBE'],  // Keserwan-Jbeil
            'ML2' => ['ML-MAT'],             // Matn
            'ML3' => ['ML-BAA'],             // Baabda
            'ML4' => ['ML-CHO', 'ML-ALE'],   // Chouf-Aley

            // North zones
            'AKK1' => ['AKK-1'],                      // Akkar
            'NOR2' => ['NOR-TRI', 'NOR-MIN'],         // Tripoli-Minieh-Danniyeh
            'NOR3' => ['NOR-BCH', 'NOR-ZGA', 'NOR-KOU', 'NOR-BAT'],  // Bcharre-Zgharta-Koura-Batroun

            // Bekaa zones
            'BQA1' => ['BQA-ZAH'],                    // Zahle
            'BQA2' => ['BQA-WBE', 'BQA-RAS'],         // West Bekaa-Rachaya
            'BQA3' => ['BH-BAA', 'BH-HER'],           // Baalbek-Hermel

            // South zones
            'SOU1' => ['SOU-SAI', 'SOU-JEZ'],         // Sidon-Jezzine
            'SOU2' => ['SOU-TYR'],                    // Tyre (Zahrani)
            'SOU3' => ['NAB-NAB', 'NAB-BIN', 'NAB-MAR', 'NAB-HAS'],  // Nabatieh-Marjayoun-Hasbaya-Bint Jbeil
        ];

        foreach ($zoneDistrictMappings as $zoneCode => $districtCodes) {
            if (!isset($zones[$zoneCode])) {
                $this->command->warn("Zone not found: {$zoneCode}");
                continue;
            }

            $zoneId = $zones[$zoneCode]->zone_id;

            foreach ($districtCodes as $districtCode) {
                if (!isset($districts[$districtCode])) {
                    $this->command->warn("District not found: {$districtCode}");
                    continue;
                }

                $districtId = $districts[$districtCode]->district_id;
                
                // Check if exists
                $exists = DB::table('zone_district')
                    ->where('zone_id', $zoneId)
                    ->where('district_id', $districtId)
                    ->exists();

                if (!$exists) {
                     DB::table('zone_district')->insert([
                        'zone_id' => $zoneId,
                        'district_id' => $districtId,
                    ]);
                }
            }
        }

        $this->command->info('Zone-district relationships seeded successfully!');
    }
}
